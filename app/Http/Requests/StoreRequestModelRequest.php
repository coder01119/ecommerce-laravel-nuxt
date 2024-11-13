<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequestModelRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "first_name" => "required|string",
            "last_name" => "required|string",
            "email" => "required|email",
            "phone_number" => "required|string",
            "message" => "required|string"
        ];
    }

    public function messages(): array
    {
        return [
            "first_name.required" => "You forgot to write your first name",
            "last_name.required" => "You forgot to write your last name",
            "email.required" => "You forgot to write your email",
            "email.email" => "Email should be valid",
            "phone_number.required" => "You forgot to write your phone",
            "message.required" => "You forgot to write your message"
        ];
    }
}