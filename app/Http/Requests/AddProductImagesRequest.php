<?php

namespace App\Http\Requests;

class AddProductImagesRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'images' => "required|array",
            'iamges.*' => "file|image"
        ];
    }

    public function messages():array
    {
        return [
            "images.required" => "You forgot to attach images",
            "images.array" => "Images has to be array of files",
            "images.*.file" => "Files has to be a file",
            "images.*.image" => "Files has to be a image",
        ];
    }
}