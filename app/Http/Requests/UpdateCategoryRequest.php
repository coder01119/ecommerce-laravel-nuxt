<?php

namespace App\Http\Requests;

class UpdateCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "parent_id" => "integer",
            "slug" => "string|unique:categories,slug",
            "name" => "string",
            "thumbnail" => "file|image"
        ];
    }

    public function messages():array
    {
        return [
            "parent_id.integer" => "Parent id has to be a integer",
            'slug.unique' => "This slug is already used",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
        ];
    }
}