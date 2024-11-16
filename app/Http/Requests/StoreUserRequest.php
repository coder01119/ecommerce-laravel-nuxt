<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users|max:255",
            "password" => "required|min:8",
            "role" => "in:admin,manager|nullable"
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "You forgot to enter name",
            "email.required" => "You forgot to enter email",
            "email.unique" => "This email is already used",
            "email.email" => "This email has incorrect format",
            "role.in" => "This role is incorrect",
        ];
    }
}