<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAttributeValueRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "value" => "",
            "item_number" => "string|nullable"
        ];
    }

    public function messages(): array
    {
        return [
        ];
    }
}