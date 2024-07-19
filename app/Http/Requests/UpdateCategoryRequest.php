<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $category_id = null;

        if($this->route("category")){
            $category_id = $this->route("category")->id;
        }

        return [
            "parent_id" => "",
            "slug" => [
                "string",
                Rule::unique("categories", "slug")->ignore($category_id)
            ],
            "name" => "string",
            "thumbnail" => "file|image",
            "order_website_url" => 'url:http,https|nullable'
        ];
    }

    public function messages():array
    {
        return [
            'slug.unique' => "This slug is already used",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
            "order_website_url.url" => "The order url have to be valid url",
        ];
    }
}