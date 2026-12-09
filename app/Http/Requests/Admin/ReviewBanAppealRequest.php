<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReviewBanAppealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'admin_comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_comment.string' => 'Комментарий должен быть текстом.',
            'admin_comment.max' => 'Комментарий не должен превышать 1000 символов.',
        ];
    }
}
