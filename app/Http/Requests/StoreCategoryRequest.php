<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "parent_id" => "integer",
            "slug" => "required|string|unique:categories,slug",
            "name" => "required|string",
            "thumbnail" => "file|image"
        ];
    }

    public function messages(): array
    {
        return [
            "parent_id.integer" => "Parent id has to be a integer",
            "slug.required" => "You forgot to write category`s slug",
            'slug.unique' => "This slug is already used",
            "name.required" => "You forgot to write category`s name",
            "thumbnail.file" => "Thumbnail has to be a file",
            "thumbnail.image" => "Thumbnail has to be a image",
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        $response = response()->json($errors->messages(), 500);

        throw new HttpResponseException($response);
    }
}