<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'role_id' => [
                'required',
                'integer',
                'exists:roles,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Выберите роль пользователя.',
            'role_id.integer' => 'Идентификатор роли должен быть числом.',
            'role_id.exists' => 'Выбранная роль не существует.',
        ];
    }
}
