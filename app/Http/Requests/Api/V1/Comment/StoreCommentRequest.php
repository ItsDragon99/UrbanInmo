<?php

namespace App\Http\Requests\Api\V1\Comment;

use App\Validation\ReviewRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('comment', $this->route('rental'));
    }

    public function rules(): array
    {
        return ReviewRules::rules();
    }
}
