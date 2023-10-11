<?php

namespace App\Http\Requests;

class UpdateProductPriceRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'min_count' => "numeric",
            'price' => "decimal:0,2"
        ];
    }

    public function messages():array
    {
        return [
            'min_count.numeric' => "The min count has to be numeric",
            'price.decimal' => "The min count has to be decimal"
        ];
    }
}