<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000',
            'price' => 'required|numeric|min:0.01',
            'type' => 'required|in:car,motorcycle'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute precisa ser prenchido',
            'model.string' => 'O modelo deve ser um texto válido',
            'model.max' => 'O modelo não pode ter mais que 255 caracteres',
            
            'year.integer' => 'O ano deve ser um número inteiro',
            'year.min' => 'O ano deve ser maior ou igual a 2000',
            
            'price.numeric' => 'O preço deve ser um número válido',
            'price.min' => 'O preço deve ser maior que 0',
            
            'type.in' => 'O tipo deve ser "car" ou "motorcycle"'
        ];
    }
}
