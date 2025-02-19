<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\EditUser;
use App\Livewire\ConfirmDelete;
use App\Livewire\RentalHistory;
use App\Livewire\ReviewForm;
use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ModalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_property_requires_typing_its_title(): void
    {
        $realEstate = RealEstate::factory()->create(['title' => 'Casa azul']);

        $component = Livewire::actingAs($realEstate->user)->test(ConfirmDelete::class)
            ->call('ask', 'real-estate', $realEstate->id)
            ->set('confirmation', 'otra cosa')
            ->call('delete')
            ->assertHasErrors('confirmation');

        $this->assertModelExists($realEstate);

        $component->set('confirmation', 'Casa azul')->call('delete')->assertDispatched('real-estate-deleted');
        $this->assertModelMissing($realEstate);
    }

    public function test_confirm_delete_checks_permissions(): void
    {
        $realEstate = RealEstate::factory()->create();

        Livewire::actingAs(User::factory()->create())->test(ConfirmDelete::class)
            ->call('ask', 'real-estate', $realEstate->id)
            ->assertForbidden();
    }

    public function test_registering_an_active_rental_marks_the_property_as_occupied(): void
    {
        $realEstate = RealEstate::factory()->create(['is_occupied' => false]);
        $tenant = User::factory()->create();

        Livewire::actingAs($realEstate->user)->test(RentalHistory::class)
            ->call('show', $realEstate->id)
            ->call('startCreate')
            ->call('selectTenant', $tenant->id)
            ->set('rent_start', now()->subMonth()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue($realEstate->fresh()->is_occupied);
    }

    public function test_tenant_reviews_finished_rental(): void
    {
        $rental = Rental::factory()->create();

        Livewire::actingAs($rental->user)->test(ReviewForm::class)
            ->call('start', $rental->id)
            ->set('rating', 4)
            ->set('comment', 'Muy buen lugar')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(4, $rental->comment->rating);
    }

    public function test_only_admins_change_roles_from_the_panel(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs(User::factory()->mod()->create())->test(EditUser::class)
            ->call('edit', $user->id)
            ->set('role', 'admin')
            ->call('save');
        $this->assertSame('user', $user->fresh()->role->value);

        Livewire::actingAs(User::factory()->admin()->create())->test(EditUser::class)
            ->call('edit', $user->id)
            ->set('role', 'mod')
            ->call('save');
        $this->assertSame('mod', $user->fresh()->role->value);
    }
}
