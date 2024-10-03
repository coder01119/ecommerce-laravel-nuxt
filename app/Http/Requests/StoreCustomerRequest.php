<?php

namespace App\Http\Requests;

class StoreCustomerRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => "required|string",
            'last_name' => "required|string",
            'email' => "required|email",
            'address_1' => "required|string",
            'address_2' => "",
            'city' => "required|string",
            'zipcode' => "required|regex:/^([0-9]{4}(?: ?[A-Za-z]{2})?)$/i",
            'state' => "string|nullable",
            'country' => "string|nullable",
            'company' => "string|nullable",
            'phone' => 'required'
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
            'first_name.required' => "You forgot to write customer`s first name",
            'last_name.required' => "You forgot to write customer`s last name",
            'address_1.required' => "You forgot to write customer`s address 1",
            'zipcode.required' => "You forgot to write customer`s zipcode",
            'zipcode.regex' => "The format of the zipcode is incorrect. The correct format is 1234, 1234AB, or 1234 AB",
            'city.required' => "You forgot to write customer`s city",
            'state.required' => "You forgot to write customer`s state",
            'email.required' => "You forgot to write customer`s email",
            'phone.required' => "You forgot to write customer`s phone",
            'email.email' => "Customer`s email have a wrong format",
            'company.required' => 'You forgot to write customer`s company name',
            'company.string' => 'The company name must be a string',
            'state.string' => 'The state must be a string',
            'country.string' => 'The country must be a string',
        ];
    }
}
