<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class GameTurnsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'players' => 'nullable|integer|min:1|max:26',
            'turns' => 'nullable|integer|min:1|max:1000',
            'start_player' => 'nullable|string|size:1|regex:/^[A-Z]$/',
        ];
    }
}
