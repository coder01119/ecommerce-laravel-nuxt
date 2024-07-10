<?php

namespace App\Http\Requests;

class UpdateQuoteRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "first_name" => "string",
            "last_name" => "string",
            'email' => "email",
            "zipcode" => "string",
            "house_number" => "string",
            "date_start" => "date",
            "date_end" => "date",
            "phone" => "",
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => "Customer`s email have a wrong format",
            "date_start.date" => "It has to be date",
            "date_end.date" => "It has to be date",
        ];
    }
}