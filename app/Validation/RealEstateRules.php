<?php

namespace App\Validation;

use App\Models\Address;
use App\Models\RealEstate;
use Illuminate\Validation\Rule;

final class RealEstateRules
{
    public static function property(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'type' => ['required', Rule::in(RealEstate::TYPES)],
            'size' => ['required', 'numeric', 'min:1'],
            'rooms' => ['required', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['required', 'integer', 'min:0', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'has_garage' => ['boolean'],
            'has_garden' => ['boolean'],
            'has_patio' => ['boolean'],
            'is_occupied' => ['boolean'],
        ];
    }

    public static function address(): array
    {
        return [
            'address' => ['required', 'string', 'max:254'],
            'zipcode' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', Rule::in(Address::STATES)],
            'country' => ['required', 'string', 'max:100'],
            'x' => ['required', 'numeric', 'between:-90,90'],
            'y' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    public static function photos(bool $required = true): array
    {
        return [
            'photos' => [$required ? 'required' : 'nullable', 'array', $required ? 'min:1' : 'min:0', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public static function store(): array
    {
        return [
            ...self::property(),
            'address' => ['required', 'array'],
            ...Rules::prefix('address', self::address()),
            ...self::photos(),
        ];
    }

    public static function update(): array
    {
        return [
            ...Rules::partial(self::property()),
            'address' => ['sometimes', 'array'],
            ...Rules::prefix('address', Rules::partial(self::address())),
        ];
    }
}
