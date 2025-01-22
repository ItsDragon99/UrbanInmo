<?php

namespace App\Http\Requests\Api\V1\RealEstate;

use App\Models\RealEstate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexRealEstateRequest extends FormRequest
{
    public function rules(): array
    {
        return array_map('array_filter', [
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(RealEstate::TYPES)],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'rooms' => ['nullable', 'integer', 'min:1'],
            'bathrooms' => ['nullable', 'integer', 'min:1'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', $this->filled('min_price') ? 'gte:min_price' : null],
            'is_occupied' => ['nullable', 'boolean'],
            'user_id' => ['nullable', 'integer'],
            'sort' => ['nullable', Rule::in(['price', '-price', 'created_at', '-created_at'])],
            'per_page' => ['nullable', 'integer', 'between:1,50'],
        ]);
    }
}
