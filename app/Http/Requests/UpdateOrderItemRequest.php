<?php

namespace App\Http\Requests;

class UpdateOrderItemRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => "exists:products,id|nullable",
            'bundle_id' => "exists:bundles,id|nullable",
            'quantity' => "integer",
            'parent_id' => "exists:order_items,id|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.integer' => "The quantity has to be in integer",
            'product_id.exists' => "This product id is not exists",
            'parent_id.exists' => "This order item id is not exists",
            'bundle_id.exists' => "This bundle id is not exists",
        ];
    }
}