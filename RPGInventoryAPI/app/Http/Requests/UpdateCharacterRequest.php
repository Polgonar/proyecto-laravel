<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCharacterRequest extends FormRequest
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
<<<<<<< Updated upstream
            'name' => [
                'sometimes',
                'required',
                'string',
                'min:3',
                'max:50',
                'unique:characters,name,' . $this->route('character'),
            ],
=======
            'name' => ['sometimes', 'required', 'string', 'min:3', 'max:50', 'unique:characters,name,' . $this->route('character')],
>>>>>>> Stashed changes
            'level' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
