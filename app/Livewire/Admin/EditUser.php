<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Services\PhotoStorage;
use App\Validation\UserRules;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditUser extends Component
{
    use WithFileUploads;

    public bool $open = false;

    public ?int $userId = null;

    public string $name = '';

    public string $email = '';

    public ?string $phone = null;

    public string $role = 'user';

    public $photo = null;

    #[On('edit-user')]
    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        $this->reset();
        $this->resetErrorBag();
        $this->fill([
            'userId' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role->value,
            'open' => true,
        ]);
    }

    public function canChangeRole(): bool
    {
        return $this->userId && auth()->user()->can('changeRole', User::find($this->userId));
    }

    public function save(PhotoStorage $storage): void
    {
        $user = User::findOrFail($this->userId);
        $this->authorize('update', $user);

        $this->email = mb_strtolower(trim($this->email));
        $data = $this->validate(UserRules::update($user), [], ['role' => 'rol']);

        if ($this->photo) {
            $storage->delete($user->photo);
            $user->photo = $storage->store($this->photo);
        }

        if ($this->canChangeRole()) {
            $user->role = Role::from($data['role']);
        }

        $user->fill(['name' => $data['name'], 'email' => mb_strtolower($data['email']), 'phone' => $data['phone'] ?: null])->save();

        $this->dispatch('user-saved');
        $this->close();
    }

    public function close(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.edit-user', [
            'user' => $this->userId ? User::find($this->userId) : null,
            'roles' => Role::cases(),
        ]);
    }
}
