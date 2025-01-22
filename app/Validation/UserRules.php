<?php

namespace App\Validation;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Validation\Rule;

final class UserRules
{
    public static function update(User $user): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'digits:10', Rule::unique('users')->ignore($user)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'role' => [Rule::enum(Role::class)],
        ];
    }
}
