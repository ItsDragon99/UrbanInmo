<?php

namespace App\Http\Requests\Api\V1\Message;

use App\Validation\MessageRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return MessageRules::rules();
    }
}
