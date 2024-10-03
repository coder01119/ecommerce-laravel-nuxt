<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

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
            "first_name" => "",
            "last_name" => "",
            "address_1" => "",
            "address_2" => "",
            "city" => "",
            "state" => "",
            'zipcode' => "regex:/^([0-9]{4}(?: ?[A-Za-z]{2})?)$/i",
            'country' => "",
            "note" => "",
            'email' => 'email',
            'phone' => "",
            'company' => "",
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
            'zipcode.regex' => "The format of the zipcode is incorrect. The correct format is 1234, 1234AB, or 1234 AB",
        ];
    }
}
