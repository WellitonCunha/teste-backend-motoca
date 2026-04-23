<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LeadsRequest extends FormRequest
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
            'email' => 'required|email', 
            'phone' => 'required|string',
            'id_vehicles' => 'required|exists:vehicles,id', 
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute precisa ser prenchido',
            'phone.string' => 'o número precisa ser no formato de string',
            'email.email' => 'Digite um endereço de email válido.',
            'id_vehicles.exists' => 'O veículo informado não existe.',
        ];
    }
}
