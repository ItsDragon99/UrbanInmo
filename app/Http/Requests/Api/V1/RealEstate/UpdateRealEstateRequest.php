<?php

namespace App\Http\Requests\Api\V1\RealEstate;

use App\Validation\RealEstateRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRealEstateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('realEstate'));
    }

    public function rules(): array
    {
        return RealEstateRules::update();
    }
}
