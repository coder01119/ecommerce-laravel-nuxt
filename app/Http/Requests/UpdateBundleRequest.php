<?php

namespace App\Http\Requests;

class UpdateBundleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "name" => "string",
            "full_name" => "string",
            "price" => "decimal:0,2",
            "extra_day_price" => "nullable|decimal:0,2",
            "is_rent" => "boolean",
            "thumbnail" => "file|image|nullable",
            "category_id" => "exists:categories,id|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "is_rent.boolean" => "The type of product has to be boolean",
            "category_id.exists" => "The category id is not exists",
        ];
    }
}