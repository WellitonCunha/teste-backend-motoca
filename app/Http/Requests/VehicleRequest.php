<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest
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
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'type'      => "$required|in:car,motorcycle",
            'brand'     => 'sometimes|string',
            'model'     => "$required|string",
            'year'      => "$required|integer|min:2000",
            'price'     => "$required|numeric|gt:0",
            'color'     => "$required|string",
            'mileage'   => "$required|integer|min:0",
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'    => 'The vehicle type is required.',
            'type.in'          => 'The vehicle type must be car or motorcycle.',
            'model.required'   => 'The vehicle model is required.',
            'year.required'    => 'The vehicle year is required.',
            'year.min'         => 'The vehicle year must be 2000 or later.',
            'price.required'   => 'The vehicle price is required.',
            'price.gt'         => 'The vehicle price must be greater than 0.',
            'color.required'   => 'The vehicle color is required.',
            'mileage.required' => 'The vehicle mileage is required.',
            'mileage.min'      => 'The vehicle mileage must be 0 or greater.',
        ];
    }
}
