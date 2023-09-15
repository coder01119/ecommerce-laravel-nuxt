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
        $customer_id = null;

        if($this->route("customer")){
            $customer_id = $this->route("customer")->id;
        }

        return [
            "first_name" => "",
            "last_name" => "",
            "address_1" => "",
            "address_2" => "",
            "city" => "",
            "state" => "",
            "zipcode" => "",
            "note" => "",
            'email' => [
                'email',
                Rule::unique("customers", "email")->ignore($customer_id),
            ],
            'phone' => [
                Rule::unique("customers", "phone")->ignore($customer_id),
            ]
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