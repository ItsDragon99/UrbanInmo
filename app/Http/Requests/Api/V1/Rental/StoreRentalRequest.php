<?php

namespace App\Http\Requests\Api\V1\Rental;

use App\Validation\RentalRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('realEstate'));
    }

    public function rules(): array
    {
        return RentalRules::rules();
    }
}
