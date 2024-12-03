<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBundleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string",
            "full_name" => "required|string",
            "price" => "required|decimal:0,2",
            "extra_day_price" => "nullable|decimal:0,2",
            "is_rent" => "required|boolean",
            "thumbnail" => "file|image|nullable",
            "category_id" => "exists:categories,id|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            "category_id.exists" => "The category id is not exists",
            "name.required" => "You forgot to write bundle`s name",
            "full_name.required" => "You forgot to write bundle`s name",
            "price.required" => "You forgot to write bundle`s price",
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "is_rent.required" => "You forgot to choose product type",
            "is_rent.boolean" => "The type of product has to be boolean",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
        ];
    }
}