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
            "attribute_id" => "required|numeric|exists:attributes,id",
        ];
    }

    public function messages(): array
    {
        return [
            "arttribute_id.required" => "You forgot to write attribute`s id",
            "arttribute_id.numeric" => "Attribute id must be integer",
        ];
    }
}