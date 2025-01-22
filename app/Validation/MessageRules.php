<?php

namespace App\Validation;

final class MessageRules
{
    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'message' => ['required', 'string', 'max:500'],
        ];
    }
}
