<?php
namespace App\Http\Requests\Public\Settings;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAvatarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'avatar' => ['required', 'file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
    public function messages(): array
    {
        return [
            'avatar.required' => 'Выберите файл изображения для аватара.',
            'avatar.image' => 'Загружаемый файл должен быть изображением.',
            'avatar.mimes' => 'Допустимые форматы: JPG, PNG или WEBP.',
            'avatar.max' => 'Размер изображения не должен превышать 2 МБ.',
        ];
    }
}
