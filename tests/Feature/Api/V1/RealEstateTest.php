<?php

namespace Tests\Feature\Api\V1;

use App\Models\Photo;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RealEstateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'title' => 'Departamento en la Roma',
            'description' => 'Luminoso y cerca del metro.',
            'type' => 'Departamento',
            'size' => 75,
            'rooms' => 2,
            'bathrooms' => 1,
            'price' => 15000,
            'has_garage' => true,
            'address' => [
                'address' => 'Colima 123',
                'zipcode' => '06700',
                'city' => 'Cuauhtémoc',
                'state' => 'Ciudad de México',
                'country' => 'México',
                'x' => 19.4194,
                'y' => -99.1617,
            ],
            'photos' => [UploadedFile::fake()->image('sala.jpg')],
        ], $overrides);
    }

    public function test_catalog_is_public_and_paginated(): void
    {
        RealEstate::factory()->count(3)->create();

        $this->getJson('/api/v1/real-estates')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'title', 'price', 'address', 'photos', 'owner' => ['name', 'phone']]],
                'links', 'meta' => ['current_page', 'total'],
            ]);
    }

    public function test_catalog_can_be_filtered(): void
    {
        RealEstate::factory()->create(['type' => 'Casa', 'price' => 20000, 'title' => 'Casa con alberca']);
        RealEstate::factory()->create(['type' => 'Oficina', 'price' => 8000]);
        RealEstate::factory()->create(['type' => 'Casa', 'price' => 90000]);

        $this->getJson('/api/v1/real-estates?type=Casa&max_price=50000')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Casa con alberca');

        $this->getJson('/api/v1/real-estates?search=ALBERCA')->assertJsonCount(1, 'data');
    }

    public function test_catalog_filters_by_state_through_the_address(): void
    {
        $jalisco = RealEstate::factory()->create();
        $jalisco->address->update(['state' => 'Jalisco']);
        RealEstate::factory()->create()->address->update(['state' => 'Yucatán']);

        $this->getJson('/api/v1/real-estates?state=Jalisco')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $jalisco->id);
    }

    public function test_invalid_filters_are_rejected(): void
    {
        $this->getJson('/api/v1/real-estates?type=Castillo&min_price=500&max_price=100')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'max_price']);
    }

    public function test_show_returns_404_json_for_missing_property(): void
    {
        $this->getJson('/api/v1/real-estates/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Recurso no encontrado.']);
    }

    public function test_guests_cannot_create_properties(): void
    {
        $this->postJson('/api/v1/real-estates', $this->payload())->assertUnauthorized();
    }

    public function test_owner_is_always_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $intruder = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/real-estates', $this->payload(['user_id' => $intruder->id]));

        $response->assertCreated()
            ->assertJsonPath('data.owner.id', $user->id)
            ->assertJsonPath('data.address.city', 'Cuauhtémoc')
            ->assertJsonCount(1, 'data.photos');

        $photo = Photo::first();
        Storage::disk('public')->assertExists('photos/'.$photo->photo);
    }

    public function test_store_validates_required_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/real-estates', ['title' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'type', 'price', 'address', 'photos']);
    }

    public function test_owner_can_partially_update_property_and_address(): void
    {
        $realEstate = RealEstate::factory()->create(['price' => 10000]);
        Sanctum::actingAs($realEstate->user);

        $this->patchJson("/api/v1/real-estates/{$realEstate->id}", [
            'price' => 12500,
            'address' => ['city' => 'Coyoacán'],
        ])->assertOk()
            ->assertJsonPath('data.price', 12500)
            ->assertJsonPath('data.address.city', 'Coyoacán');
    }

    public function test_other_users_cannot_update_or_delete_a_property(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/v1/real-estates/{$realEstate->id}", ['price' => 1])->assertForbidden();
        $this->deleteJson("/api/v1/real-estates/{$realEstate->id}")->assertForbidden();
    }

    public function test_moderators_can_manage_any_property(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs(User::factory()->mod()->create());

        $this->patchJson("/api/v1/real-estates/{$realEstate->id}", ['title' => 'Moderado'])->assertOk();
    }

    public function test_delete_removes_property_address_and_photo_files(): void
    {
        $realEstate = RealEstate::factory()->create();
        Storage::disk('public')->put('photos/foto.jpg', 'contenido');
        $realEstate->photos()->create(['photo' => 'foto.jpg']);
        Sanctum::actingAs($realEstate->user);

        $this->deleteJson("/api/v1/real-estates/{$realEstate->id}")->assertNoContent();

        $this->assertModelMissing($realEstate);
        $this->assertDatabaseCount('addresses', 0);
        $this->assertDatabaseCount('photos', 0);
        Storage::disk('public')->assertMissing('photos/foto.jpg');
    }

    public function test_owner_can_add_photos_and_remove_them_except_the_last_one(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs($realEstate->user);

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/photos", [
            'photos' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertCreated()->assertJsonCount(2, 'data');

        [$first, $last] = $realEstate->photos()->get()->all();

        $this->deleteJson("/api/v1/photos/{$first->id}")->assertNoContent();
        $this->deleteJson("/api/v1/photos/{$last->id}")->assertUnprocessable();
    }

    public function test_photos_must_be_images(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs($realEstate->user);

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/photos", [
            'photos' => [UploadedFile::fake()->create('virus.exe', 10)],
        ])->assertUnprocessable()->assertJsonValidationErrors('photos.0');
    }
}
