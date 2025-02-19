<?php

namespace Tests\Feature\Livewire;

use App\Livewire\RealEstateForm;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class RealEstateFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_publishes_a_property_with_photos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(RealEstateForm::class)
            ->call('create')
            ->set('title', 'Loft en la Roma')
            ->set('size', 60)
            ->set('price', 14000)
            ->set('address.address', 'Orizaba 100')
            ->set('address.zipcode', '06700')
            ->set('address.city', 'Cuauhtémoc')
            ->set('address.state', 'Ciudad de México')
            ->set('address.x', 19.41)
            ->set('address.y', -99.16)
            ->set('photos', [UploadedFile::fake()->image('loft.jpg')])
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('real-estate-saved');

        $realEstate = $user->realEstates()->first();
        $this->assertSame('Loft en la Roma', $realEstate->title);
        $this->assertCount(1, $realEstate->photos);
    }

    public function test_editing_updates_the_property_address(): void
    {
        $realEstate = RealEstate::factory()->create();
        $other = RealEstate::factory()->create();

        Livewire::actingAs($realEstate->user)->test(RealEstateForm::class)
            ->call('edit', $realEstate->id)
            ->set('address.state', 'Jalisco')
            ->set('address.city', 'Zapopan')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Zapopan', $realEstate->address->fresh()->city);
        $this->assertNotSame('Zapopan', $other->address->fresh()->city);
    }

    public function test_users_cannot_edit_properties_of_others(): void
    {
        $realEstate = RealEstate::factory()->create();

        Livewire::actingAs(User::factory()->create())->test(RealEstateForm::class)
            ->call('edit', $realEstate->id)
            ->assertForbidden();
    }
}
