<?php

namespace App\Http\Requests;

class StoreOrderItemRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => "required|exists:products,id",
            'bundle_id' => "exists:bundles,id|nullable",
            'quantity' => "required|integer",
            'parent_id' => "exists:order_items,id|nullable",
            "return_only_item" => "boolean"
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => "The product id is required",
            'quantity.required' => "The quantity is required",
            'type.required' => "The type of order item is required",
            'total.decimal' => "The total has to be in decimal",
            'product_id.exists' => "This product id is not exists",
            'bundle_id.exists' => "This bundle id is not exists",
            'parent_id.exists' => "This order item id is not exists",
        ];
    }
}