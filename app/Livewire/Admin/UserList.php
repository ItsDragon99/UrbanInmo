<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    #[On('user-saved'), On('user-deleted')]
    public function refresh(): void {}

    public function render()
    {
        $term = '%'.mb_strtolower($this->search).'%';

        return view('livewire.admin.user-list', [
            'users' => User::query()
                ->withCount('realEstates')
                ->when($this->search, fn ($q) => $q->where(fn ($q) => $q
                    ->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$term])))
                ->when(Role::tryFrom($this->role), fn ($q, $role) => $q->where('role', $role))
                ->orderBy('name')
                ->paginate(10),
            'roles' => Role::cases(),
        ]);
    }
}
