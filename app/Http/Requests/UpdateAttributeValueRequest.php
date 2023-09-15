<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAttributeValueRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $attribute_value_id = null;

        if($this->route("attribute_value")){
            $attribute_value_id = $this->route("attribute_value")->id;
        }

        return [
            "slug" => [
                Rule::unique("attributes_values", "slug")->ignore($attribute_value_id),
            ],
            "name" => ""
        ];
    }

    public function messages(): array
    {
        return [
            "slug.unique" => "This slug has already used",
        ];
    }
}