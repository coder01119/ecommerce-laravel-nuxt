<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachAttributeValueRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $product_id = $this->route("order_item")->product->id;

        return [
            "attribute_value_id" => [
                "required",
                "exists:attributes_values,id",
                Rule::exists("products_attribute_values", "value_id")->where(function ( Builder $query ) use ($product_id){
                    return $query->where('product_id', $product_id);
                })
            ]
        ];
    }

    public function messages(): array
    {
        return [
            "attribute_value_id.exists" => "This attribute value id is not exists or is not connected to product",
            "attribute_value_id.required" => "The attribute value id is required"
        ];
    }
}