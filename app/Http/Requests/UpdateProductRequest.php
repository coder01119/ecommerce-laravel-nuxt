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
            "category_id" => "exists:categories,id|nullable",
            "name" => "string",
            "stock" => "integer",
            "price" => "decimal:0,2",
            "sale_price" => "decimal:0,2|nullable",
            "sale_start" => "date|nullable",
            "sale_end" => "date|nullable",
            "parent_id" => "",
            "description" => "",
            "thumbnail" => "file|image|nullable",
            "extra_day_price" => "decimal:0,2",
            "is_rent" => "boolean",
            "qr_code_url" => "url|nullable",
            "packing_name" => "",
            "width" => "nullable",
            "height" => "nullable",
            "length" => "nullable",
            "weight" => "nullable|numeric",
            "youtube_url" => "nullable",
            "short_name" => "nullable",
            "min_order_count" => "integer",
            "max_order_count" => "integer",
            "sort" => "integer",
        ];
    }

    public function messages(): array
    {
        return [
            "category_id.exists" => "The category id is not exists",
            "stock.integer" => "The stock has to be integer",
            "price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "sale_price.decimal" => "The price has to be in decimal with 2 digits after the decimal point",
            "sale_start.date" => "The start of sale have to be date",
            "sale_end.date" => "The end of sale have to be date",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "extra_day_price.decimal" => "The extra day price has to be in decimal with 2 digits after the decimal point",
            "qr_code_url.url" => "QR code should be url",
            "sort.integer" => "The sort has to be integer",
            "is_rent.boolean" => "The type of product has to be boolean",
        ];
    }
}