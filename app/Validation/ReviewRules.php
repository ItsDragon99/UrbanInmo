<?php

namespace App\Validation;

final class ReviewRules
{
    public static function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'min:6', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ];
    }
}
