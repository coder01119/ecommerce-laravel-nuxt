<?php

namespace App\Http\Requests;

class UpdateProductImageRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'image' => "file|image"
        ];
    }

    public function messages():array
    {
        return [
            "image.file" => "The image has to be a file",
            "image.image" => "The image has to be a image",
        ];
    }
}