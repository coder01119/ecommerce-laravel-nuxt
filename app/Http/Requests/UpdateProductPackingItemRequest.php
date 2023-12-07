<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductPackingItemRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string",
            "count" => "integer",
            "sort" => "integer",
            "linked_product_id" => "integer|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "You forgot to add id of name",
        ];
    }
}
