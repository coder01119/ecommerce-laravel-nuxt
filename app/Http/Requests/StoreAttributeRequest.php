<?php

namespace App\Http\Requests;

class StoreAttributeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'slug' => "required|unique:attributes,slug",
            'name' => "required|string",
            'thumbnail' => "file|image"
        ];
    }

    public function messages():array
    {
        return [
            "slug.required" => "You forgot to write attribute`s slug",
            "slug.unique" => "This slug has already use",
            "name.required" => "You forgot to write attribute`s name",
            "thumbnail.file" => "Your thumbnail must be a file",
            "thumbnail.image" => "Your thumbnail must be a image"
        ];
    }
}