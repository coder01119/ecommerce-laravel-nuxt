<?php

namespace App\Http\Requests;

class StoreAttributeValueRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "value" => "required",
            "item_number" => "string|nullable"
        ];
    }

    public function messages(): array
    {
        return [
            "value.required" => "You forgot to write name",
        ];
    }
}