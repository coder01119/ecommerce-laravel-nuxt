<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateShippingCostRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "address" => "string",
            "cart_total" => "numeric",
            "cart_items" => "array",
            "cart_items.*.product_id" => "exists:products,id",
            "cart_items.*.quantity" => "integer"
        ];
    }

    public function messages()
    {
        return [
            "cart_items.array" => "The cart_items have to be array",
            "cart_total.numeric" => "The cart total have to be numeric",
            "cart_items.*.product_id.exists" => "Some product id is not exists",
            "cart_items.*.quantity.integer" => "Some quantity is not integer",
        ];
    }
}