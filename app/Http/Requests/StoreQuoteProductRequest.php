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
            "products" => "required|array",
            "products.*.product_id" => "required|integer",
            "products.*.quantity" => "required|integer",
            "products.*.children" => "array",
            "products.*.children.*.product_id" => "required|integer",
            "products.*.children.*.quantity" => "required|integer",
        ];
    }

    public function messages(): array
    {
        return [
            "products.required" => "You forgot to add products",
            "products.*.product_id.required" => "Product ID is required for all products",
            "products.*.quantity.required" => "Quantity is required for all products",
            "products.*.children.product_id.required" => "Product ID is required for all products",
            "products.*.children.quantity.required" => "Quantity is required for all products",
        ];
    }
}