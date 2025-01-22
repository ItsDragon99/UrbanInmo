<?php

namespace App\Http\Requests\Api\V1\User;

use App\Validation\Rules;
use App\Validation\UserRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->route('user');

        if (! $this->user()->can('update', $target)) {
            return false;
        }

        return ! $this->has('role') || $this->user()->can('changeRole', $target);
    }

    public function rules(): array
    {
        return Rules::partial(UserRules::update($this->route('user')));
    }
}
