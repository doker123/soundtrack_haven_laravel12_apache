<?php

namespace App\Http\Requests\Public;

use App\Models\Playlist;
use Illuminate\Foundation\Http\FormRequest;

class AddPlaylistTrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        $playlist = $this->route('playlist');
        return $playlist !== null && $this->user()?->can('update', $playlist);
    }

    public function rules(): array
    {
        return [
            'track_id' => ['required', 'integer', 'exists:tracks,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'track_id.required' => 'Не выбран трек для добавления.',
            'track_id.integer' => 'Некорректный идентификатор трека.',
            'track_id.exists' => 'Выбранный трек не найден.',
        ];
    }
}
