<?php

namespace App\Http\Requests\Api\V1\Comment;

use App\Validation\ReviewRules;
use App\Validation\Rules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('comment'));
    }

    public function rules(): array
    {
        return Rules::partial(ReviewRules::rules());
    }
}
