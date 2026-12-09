<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.string' => 'Поисковый запрос должен быть текстом.',
            'search.max' => 'Поисковый запрос слишком длинный.',
            'role_id.integer' => 'Выберите корректную роль.',
            'role_id.exists' => 'Выбранная роль не существует.',
        ];
    }
}
