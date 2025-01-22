<?php

namespace App\Validation;

final class RentalRules
{
    /** @param  string|null  $currentStart  Inicio guardado, para validar `rent_end` */
    public static function rules(?string $currentStart = null): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'rent_start' => ['required', 'date'],
            'rent_end' => ['nullable', 'date', 'after:'.($currentStart ?? 'rent_start')],
            'reason_end' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
