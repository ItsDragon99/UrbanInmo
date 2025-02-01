<?php

namespace Tests\Feature\Api\V1;

use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RentalTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_registers_a_rental_for_a_tenant(): void
    {
        $realEstate = RealEstate::factory()->create();
        $tenant = User::factory()->create();
        Sanctum::actingAs($realEstate->user);

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/rentals", [
            'user_id' => $tenant->id,
            'rent_start' => '2024-01-01',
            'rent_end' => '2024-06-30',
            'reason_end' => 'Fin de contrato',
        ])->assertCreated()
            ->assertJsonPath('data.tenant.id', $tenant->id)
            ->assertJsonPath('data.rent_end', '2024-06-30');
    }

    public function test_rental_end_must_be_after_start(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs($realEstate->user);

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/rentals", [
            'user_id' => User::factory()->create()->id,
            'rent_start' => '2024-06-01',
            'rent_end' => '2024-01-01',
        ])->assertUnprocessable()->assertJsonValidationErrors('rent_end');
    }

    public function test_non_owners_cannot_register_or_list_rentals(): void
    {
        $realEstate = RealEstate::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/rentals", [
            'user_id' => User::factory()->create()->id,
            'rent_start' => '2024-01-01',
        ])->assertForbidden();

        $this->getJson("/api/v1/real-estates/{$realEstate->id}/rentals")->assertForbidden();
    }

    public function test_tenant_can_view_their_rental_but_not_edit_it(): void
    {
        $rental = Rental::factory()->create();
        Sanctum::actingAs($rental->user);

        $this->getJson("/api/v1/rentals/{$rental->id}")->assertOk()->assertJsonPath('data.id', $rental->id);
        $this->patchJson("/api/v1/rentals/{$rental->id}", ['reason_end' => 'x'])->assertForbidden();
    }

    public function test_me_rentals_lists_only_the_authenticated_tenant_rentals(): void
    {
        $tenant = User::factory()->create();
        Rental::factory()->count(2)->for($tenant)->create();
        Rental::factory()->create();
        Sanctum::actingAs($tenant);

        $this->getJson('/api/v1/me/rentals')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['real_estate' => ['id', 'title']]]]);
    }

    public function test_owner_can_close_and_delete_a_rental(): void
    {
        $rental = Rental::factory()->active()->create();
        Sanctum::actingAs($rental->realEstate->user);

        $this->patchJson("/api/v1/rentals/{$rental->id}", [
            'rent_end' => $rental->rent_start->addMonth()->toDateString(),
            'reason_end' => 'Mudanza',
        ])->assertOk()->assertJsonPath('data.reason_end', 'Mudanza');

        $this->deleteJson("/api/v1/rentals/{$rental->id}")->assertNoContent();
        $this->assertModelMissing($rental);
    }
}
