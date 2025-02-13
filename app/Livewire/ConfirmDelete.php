<?php

namespace App\Livewire;

use App\Actions\Jetstream\DeleteUser;
use App\Models\Message;
use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use App\Services\RealEstateService;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmDelete extends Component
{
    private const MODELS = [
        'real-estate' => RealEstate::class,
        'user' => User::class,
        'rental' => Rental::class,
        'message' => Message::class,
    ];

    private const TYPE_TO_CONFIRM = ['real-estate', 'user'];

    public bool $open = false;

    public string $model = '';

    public ?int $id = null;

    public string $name = '';

    public string $confirmation = '';

    #[On('confirm-delete')]
    public function ask(string $model, int $id): void
    {
        $record = $this->find($model, $id);
        $this->authorize('delete', $record);

        $this->model = $model;
        $this->id = $id;
        $this->name = $record->title ?? $record->name ?? '';
        $this->confirmation = '';
        $this->resetErrorBag();
        $this->open = true;
    }

    public function delete(RealEstateService $realEstates, DeleteUser $deleteUser): void
    {
        $record = $this->find($this->model, $this->id);
        $this->authorize('delete', $record);

        if ($this->requiresTyping() && trim($this->confirmation) !== $this->name) {
            $this->addError('confirmation', 'El texto no coincide.');

            return;
        }

        match (true) {
            $record instanceof RealEstate => $realEstates->delete($record),
            $record instanceof User => $deleteUser->delete($record),
            default => $record->delete(),
        };
        $this->dispatch($this->model.'-deleted', id: $this->id);
        $this->close();
    }

    public function close(): void
    {
        $this->reset();
    }

    public function requiresTyping(): bool
    {
        return in_array($this->model, self::TYPE_TO_CONFIRM, true);
    }

    private function find(string $model, int $id): Model
    {
        abort_unless(isset(self::MODELS[$model]), 404);

        return self::MODELS[$model]::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.confirm-delete');
    }
}
