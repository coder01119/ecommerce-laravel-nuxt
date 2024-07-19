<?php

namespace App\Http\Requests;

class StoreCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "parent_id" => "",
            "slug" => "required|string|unique:categories,slug",
            "name" => "required|string",
            "thumbnail" => "file|image",
            "order_website_url" => 'url:http,https|nullable'
        ];
    }

    public function messages(): array
    {
        return [
            "slug.required" => "You forgot to write category`s slug",
            'slug.unique' => "This slug is already used",
            "name.required" => "You forgot to write category`s name",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "order_website_url.url" => "The order url have to be valid url",
        ];
    }
}