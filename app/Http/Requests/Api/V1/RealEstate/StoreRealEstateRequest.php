<?php

namespace App\Http\Requests\Api\V1\RealEstate;

use App\Models\RealEstate;
use App\Validation\RealEstateRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreRealEstateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', RealEstate::class);
    }

    public function rules(): array
    {
        return RealEstateRules::store();
    }
}
