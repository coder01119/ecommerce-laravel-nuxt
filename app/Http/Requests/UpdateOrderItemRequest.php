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
            'quantity' => "integer",
            'type' => "",
            'parent_id' => "exists:order_items,id|nullable",
            'total' => "decimal:0,2"
        ];
    }

    public function messages(): array
    {
        return [
            'total.decimal' => "The total has to be in decimal",
            'product_id.exists' => "This product id is not exists",
            'parent_id.exists' => "This order item id is not exists",
        ];
    }
}