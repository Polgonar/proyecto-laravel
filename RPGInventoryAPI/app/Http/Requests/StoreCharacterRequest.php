<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
<<<<<<< Updated upstream
use Illuminate\Validation\Rule;

class StoreCharacterRequest extends FormRequest
=======

<<<<<<<< Updated upstream:RPGInventoryAPI/app/Http/Requests/LoginRequest.php
class LoginRequest extends FormRequest
========
class StoreCharacterRequest extends FormRequest
>>>>>>>> Stashed changes:RPGInventoryAPI/app/Http/Requests/StoreCharacterRequest.php
>>>>>>> Stashed changes
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'name' => ['required', 'string', 'min:3', 'max:50', Rule::unique('characters', 'name')],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
=======
<<<<<<<< Updated upstream:RPGInventoryAPI/app/Http/Requests/LoginRequest.php
            //
========
            'name' => ['required', 'string', 'min:3', 'max:50', 'unique:characters,name'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
>>>>>>>> Stashed changes:RPGInventoryAPI/app/Http/Requests/StoreCharacterRequest.php
>>>>>>> Stashed changes
        ];
    }
}
