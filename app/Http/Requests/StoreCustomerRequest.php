<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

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
            'email' => "required|email|unique:customers,email",
            'address_1' => "required|string",
            'address_2' => "required|string",
            'city' => "required|string",
            'zipcode' => "required|string",
            'state' => "required|string",
            'phone' => 'required|unique:customers,phone',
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
            'address_2.required' => "You forgot to write customer`s address 2",
            'zipcode.required' => "You forgot to write customer`s zipcode",
            'city.required' => "You forgot to write customer`s city",
            'state.required' => "You forgot to write customer`s state",
            'email.required' => "You forgot to write customer`s email",
            'phone.required' => "You forgot to write customer`s phone",
            'email.email' => "Customer`s email have a wrong format",
            'email.unique' => "This email is already used",
            'phone.unique' => "This phone is already used",
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        $response = response()->json($errors->messages(), 400);

        throw new HttpResponseException($response);
    }
}