<?php

namespace App\Http\Requests;

class StoreProductPriceRequest extends BaseRequest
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
            'min_count' => "required|numeric",
            'price' => "required|decimal:0,2"
        ];
    }

    public function messages():array
    {
        return [
            'product_id.required' => "The product id is required",
            'product_id.exists' => "This id is not exists",
            'min_count.required' => "The min count is required",
            'min_count.numeric' => "The min count has to be numeric",
            'price.required' => "The price is required",
            'price.decimal' => "The min count has to be decimal"
        ];
    }
}