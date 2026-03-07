<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryMovementRequest extends FormRequest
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
            'character_id' => ['required', 'exists:characters,id'],
            'item_id' => ['required', 'exists:items,id'],
            'type' => ['required', 'string', 'in:equip,unequip,buy,sell,loot,discard'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
