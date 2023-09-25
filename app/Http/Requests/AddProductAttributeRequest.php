<?php

namespace App\Http\Requests;

class AddProductAttributeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "value_id" => "required|exists:attributes_values,id",
        ];
    }

    public function messages(): array
    {
        return [
            "value_id.required" => "You forgot to write attribute value`s id",
            "value_id.exists" => "This id is not exists",
        ];
    }
}