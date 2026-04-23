<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UsersStoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        return [
            'email' => 'unique:users|required|email',
            'password' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'O campo :attribute precisa ser prenchido',
            'email.email' => 'O e-mail é inválido',
            'email.unique' => 'O e-mail já está cadastrado',
        ];
    }
}
