<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "exists:categories,id",
            "name" => "string",
            "stock" => "integer",
            "price" => "decimal:0,2",
            "parent_id" => "",
            "description" => "",
            "thumbnail" => "file|image",
            'images' => "array",
            'iamges.*' => "file|image"
        ];
    }

    public function messages(): array
    {
        return [
            "category_id.exists" => "The category id is not exists",
            "stock.integer" => "The stock has to be integer",
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "images.array" => "Images has to be array of files",
            "images.*.file" => "Files has to be a file",
            "images.*.image" => "Files has to be a image",
        ];
    }
}