<?php

namespace App\Http\Requests\Public;
use Illuminate\Foundation\Http\FormRequest;
class StoreBanAppealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isBanned();
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Пожалуйста, опишите причину обжалования.',
            'reason.min' => 'Сообщение должно содержать не менее 10 символов.',
            'reason.max' => 'Сообщение не должно превышать 2000 символов.',
        ];
    }
}
