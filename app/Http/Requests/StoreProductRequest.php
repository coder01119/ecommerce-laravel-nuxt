<?php

namespace App\Http\Requests;

class StoreProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "exists:categories,id|nullable",
            "name" => "required|string",
            "stock" => "integer",
            "price" => "decimal:0,2",
            "parent_id" => "",
            "description" => "",
            "thumbnail" => "file|image",
            'images' => "array",
            'iamges.*' => "file|image",
            'attributes_values' => "array",
            'attributes_values.*' => "exists:attributes_values,id"
        ];
    }

    public function messages():array
    {
        return [
            "category_id.exists" => "The category id is not exists",
            "name.required" => "You forgot to write product`s name",
            "stock.integer" => "The stock has to be integer",
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "images.array" => "Images has to be array of files",
            "images.*.file" => "Files has to be a file",
            "images.*.image" => "Files has to be a image",
            "attributes_values.array" => "The attributes_values has to be array of ids",
            "attributes_values.*.exists" => "Some of values is not exists",
        ];
    }
}