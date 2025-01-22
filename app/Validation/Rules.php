<?php

namespace App\Validation;

final class Rules
{
    /**
     * @param  array<string, array<int, mixed>>  $rules
     * @return array<string, array<int, mixed>>
     */
    public static function partial(array $rules): array
    {
        return array_map(
            fn (array $fieldRules) => ['sometimes', ...array_values(array_filter($fieldRules, fn ($rule) => $rule !== 'required'))],
            $rules,
        );
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    public static function prefix(string $prefix, array $rules): array
    {
        return collect($rules)->mapWithKeys(fn ($rule, $key) => [$prefix.'.'.$key => $rule])->all();
    }
}
