<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuoteProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "product_id" => "exists:products,id|nullable",
            "quantity" => "integer",
            'parent_id' => "exists:quote_product_items,id|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.integer' => "The quantity has to be in integer",
            'product_id.exists' => "This product id is not exists",
            'parent_id.exists' => "This quote item id is not exists",
        ];
    }
}