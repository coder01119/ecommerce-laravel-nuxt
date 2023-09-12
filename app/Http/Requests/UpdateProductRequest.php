<?php

namespace App\Http\Requests;

class UpdateProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "integer",
            "name" => "string",
            "stock" => "integer",
            "price" => "decimal:2",
            "parent_id" => "integer"
        ];
    }

    public function messages(): array
    {
        return [
            "category_id.integer" => "The category id has to be integer",
            "stock.integer" => "The stock has to be integer",
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "parent_id.integer" => "The parent id has to be integer",
        ];
    }
}