<?php

namespace App\Http\Requests;

class UpdateCustomerRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'email|unique:customers,email',
            'phone' => 'unique:customers,phone',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.email' => "Customer`s email have a wrong format",
            'email.unique' => "This email is already used",
            'phone.unique' => "This phone is already used",
        ];
    }
}