<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetChildrenProductRequest extends BaseRequest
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
            'children_id' => [
                "required", 
                "exists:products,id",
                Rule::unique('children_products', "children_id")->where("parent_id", $product->id),
                "not_in:".$product->id,
            ]
        ];
    }

    public function messages():array
    {
        return [
            "children_id.required" => "You forgot to fill id of children product",
            "children_id.exists" => "This product is not exists",
            "children_id.unique" => "You have already add this children",
            "children_id.not_in" => "You can not add the same product"
        ];
    }
}