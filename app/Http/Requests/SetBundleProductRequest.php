<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetBundleProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $bundle = $this->route("bundle");

        return [
            'product_id' => [
                "required", 
                "exists:products,id",
                Rule::unique('bundle_product', "product_id")->where("bundle_id", $bundle->id)
            ],
            'quantity' => [
                "required",
                "integer"
            ]
        ];
    }

    public function messages():array
    {
        return [
            "product_id.required" => "You forgot to fill id of product",
            "product_id.exists" => "This product is not exists",
            "product_id.unique" => "You have already add this product to this bundle",
            "quantity.required" => "You forgot to fill quantity of product in this bundle",
            "quantity.integer" => "Quantity have to be integer",
        ];
    }
}