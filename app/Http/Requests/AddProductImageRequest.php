<?php

namespace App\Http\Requests;

class AddProductImageRequest extends BaseRequest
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

    public function messages(): array
    {
        return [
            "image.required" => "You forgot to attach image",
            "image.image" => "Files has to be a image",
        ];
    }
}
