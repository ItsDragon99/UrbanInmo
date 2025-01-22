<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Actions\Fortify\PasswordValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    use PasswordValidationRules;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'digits:10', 'unique:users,phone'],
            'password' => $this->passwordRules(),
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
