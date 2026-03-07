<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
            'name'  => ['sometimes', 'required', 'string', 'max:100'],
            'type'  => ['sometimes', 'required', 'string', 'in:weapon,armor,consumable,accessory'],
            'slot'  => ['nullable', 'string', 'in:head,chest,hands,legs,feet,main_hand,off_hand,neck,finger'],
            'power' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000'],
        ];
    }
}
