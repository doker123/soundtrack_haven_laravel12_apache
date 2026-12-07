<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin'); 
    }

    
    public function rules(): array
    {
        return [
            'name'=> ['required', 'string', 'max:255'],
            'image'=>['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bio'=> ['nullable', 'string', 'max:1000']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя автора',
            'name.max'      => 'Имя не длиннее 255 символов',
            'bio.string'    => 'Биография должнабыть строкой',
            'bio.max'       => 'Максимум 1000 символов'
        ];
    }
}
