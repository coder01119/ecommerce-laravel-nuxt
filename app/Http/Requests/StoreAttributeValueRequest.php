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
            "slug" => "required|unique:attributes_values,slug",
            "name" => "required"
        ];
    }

    public function messages(): array
    {
        return [
            "slug.required" => "You forgot to write slug",
            "slug.unique" => "This slug has already used",
            "name.required" => "You forgot to write name",
        ];
    }
}