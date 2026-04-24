<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LeadRequest extends FormRequest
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
            'name'          => 'required|string|max:255',
            'email'         => 'required|email',
            'phone'         => ['required', 'string', 'regex:/^\d{10,11}$/'],
            'vehicle_id'    => 'required|exists:vehicles,id',
            'message'       => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'Please provide a valid email address.',
            'phone.regex' => 'Please provide a valid phone number with area code. Ex: 11999999999',
            'vehicle_id.exists' => 'The selected vehicle does not exist.',
        ];
    }
}
