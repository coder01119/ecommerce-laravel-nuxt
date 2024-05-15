<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetUpsellProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $product = $this->route("product");

        return [
            'upsell_id' => [
                "required", 
                "exists:products,id",
                Rule::unique('upsells', "upsell_id")->where("product_id", $product->id),
                "not_in:".$product->id,
            ]
        ];
    }

    public function messages():array
    {
        return [
            "upsell_id.required" => "You forgot to fill id of upsell product",
            "upsell_id.exists" => "This product is not exists",
            "upsell_id.unique" => "You have already add this upsell",
            "upsell_id.not_in" => "You can not add the same product"
        ];
    }
}