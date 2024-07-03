<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "product_id" => "required|exists:products,id",
            "quantity" => "required|integer",
            "parent_id" => "exists:quote_product_items,id|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            "product_id.required" => "Product ID is required for all products",
            "product_id.exists" => "This product is not exists",
            "quantity.required" => "Quantity is required for all products",
            "quantity.integer" => "Quantity have to be integer",
            "parent_id.exists" => "This quote item is not exists",
        ];
    }
}