<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Catalog;
use App\Livewire\ContactForm;
use App\Models\RealEstate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_by_type_and_price(): void
    {
        RealEstate::factory()->create(['title' => 'Casa barata', 'type' => 'Casa', 'price' => 8000]);
        RealEstate::factory()->create(['title' => 'Casa cara', 'type' => 'Casa', 'price' => 90000]);
        RealEstate::factory()->create(['title' => 'Oficina centro', 'type' => 'Oficina', 'price' => 8000]);

        Livewire::test(Catalog::class)
            ->set('type', 'Casa')
            ->set('max_price', '10000')
            ->assertSee('Casa barata')
            ->assertDontSee('Casa cara')
            ->assertDontSee('Oficina centro')
            ->call('clearFilters')
            ->assertSee('Casa cara');
    }

    public function test_contact_form_sends_message_to_owner(): void
    {
        $realEstate = RealEstate::factory()->create();

        Livewire::test(ContactForm::class, ['realEstate' => $realEstate])
            ->set('name', 'Ana')
            ->set('email', 'ana@example.com')
            ->set('phone', '5512345678')
            ->set('message', '¿Sigue disponible?')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('messages', ['user_id' => $realEstate->user_id, 'real_estate_id' => $realEstate->id]);
    }

    public function test_contact_form_validates_phone(): void
    {
        Livewire::test(ContactForm::class, ['realEstate' => RealEstate::factory()->create()])
            ->set('name', 'Ana')->set('email', 'ana@example.com')->set('phone', '123')->set('message', 'Hola')
            ->call('submit')
            ->assertHasErrors(['phone']);
    }
}
