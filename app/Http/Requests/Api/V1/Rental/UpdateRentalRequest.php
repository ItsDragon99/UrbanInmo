<?php

namespace App\Http\Requests\Api\V1\Rental;

use App\Validation\RentalRules;
use App\Validation\Rules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('rental'));
    }

    public function rules(): array
    {
        return Rules::partial(RentalRules::rules(
            $this->has('rent_start') ? null : $this->route('rental')->rent_start?->toDateString()
        ));
    }
}
