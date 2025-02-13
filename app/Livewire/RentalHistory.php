<?php

namespace App\Livewire;

use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use App\Validation\RentalRules;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Historial de rentas de un inmueble con alta y edición en el mismo modal.
 * Une RentList y RentDetails (que se montaba una vez por renta).
 */
class RentalHistory extends Component
{
    public bool $open = false;

    public ?int $realEstateId = null;

    /** null = solo listado; 0 = nueva renta; >0 = edición. */
    public ?int $editing = null;

    public string $tenantSearch = '';

    public ?int $user_id = null;

    public string $rent_start = '';

    public ?string $rent_end = null;

    public ?string $reason_end = null;

    #[On('show-rentals')]
    public function show(int $id): void
    {
        $this->authorize('update', RealEstate::findOrFail($id));
        $this->reset();
        $this->realEstateId = $id;
        $this->open = true;
    }

    public function startCreate(): void
    {
        $this->resetForm();
        $this->editing = 0;
        $this->rent_start = today()->toDateString();
    }

    public function startEdit(int $rentalId): void
    {
        $rental = $this->realEstate()->rentals()->with('user')->findOrFail($rentalId);
        $this->resetForm();
        $this->editing = $rental->id;
        $this->user_id = $rental->user_id;
        $this->tenantSearch = $rental->user->name;
        $this->rent_start = $rental->rent_start->toDateString();
        $this->rent_end = $rental->rent_end?->toDateString();
        $this->reason_end = $rental->reason_end;
    }

    public function selectTenant(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->user_id = $user->id;
        $this->tenantSearch = $user->name;
    }

    public function updatedTenantSearch(): void
    {
        $this->user_id = null;
    }

    public function save(): void
    {
        $realEstate = $this->realEstate();
        $this->authorize('update', $realEstate);

        $values = $this->validate(RentalRules::rules(), [], ['user_id' => 'inquilino']);
        $values['rent_end'] = $values['rent_end'] ?: null;
        $values['reason_end'] = $values['reason_end'] ?: null;

        $this->editing
            ? $realEstate->rentals()->findOrFail($this->editing)->update($values)
            : $realEstate->rentals()->create($values);

        $this->resetForm();
        $this->dispatch('rental-saved');
    }

    public function delete(int $rentalId): void
    {
        $rental = $this->realEstate()->rentals()->findOrFail($rentalId);
        $this->authorize('delete', $rental);
        $rental->delete();
        $this->dispatch('rental-saved');
    }

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    public function close(): void
    {
        $this->reset();
    }

    private function resetForm(): void
    {
        $this->reset(['editing', 'tenantSearch', 'user_id', 'rent_start', 'rent_end', 'reason_end']);
        $this->resetErrorBag();
    }

    private function realEstate(): RealEstate
    {
        return RealEstate::findOrFail($this->realEstateId);
    }

    public function render()
    {
        $realEstate = $this->realEstateId ? RealEstate::find($this->realEstateId) : null;

        return view('livewire.rental-history', [
            'realEstate' => $realEstate,
            'rentals' => $realEstate?->rentals()->with(['user', 'comment'])->latest('rent_start')->get() ?? collect(),
            'candidates' => $this->editing !== null && ! $this->user_id && mb_strlen($this->tenantSearch) >= 2
                ? User::whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($this->tenantSearch).'%'])
                    ->whereKeyNot($realEstate?->user_id)->orderBy('name')->take(5)->get()
                : collect(),
        ]);
    }
}
