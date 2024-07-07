<?php

namespace App\Http\Requests;


class SendContactRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "first_name" => "required",
            "last_name" => "required",
            "email" => "required|email",
            "phone" => "required",
            "message" => "required"
        ];
    }

    public function messages(): array
    {
        return [
            "first_name.required" => "You forgot to write your first name",
            "last_name.required" => "You forgot to write your last name",
            "email.required" => "You forgot to write your email",
            "email.email" => "Email should be valid",
            "phone.required" => "You forgot to write your phone",
            "message.required" => "You forgot to write your message"
        ];
    }
}
