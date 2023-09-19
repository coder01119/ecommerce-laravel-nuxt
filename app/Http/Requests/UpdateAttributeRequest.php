<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAttributeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $attribute_id = null;

        if($this->route("attribute")){
            $attribute_id = $this->route("attribute")->id;
        }

        return [
            'slug' => [
                Rule::unique("attributes", "slug")->ignore($attribute_id),
            ],
            "name" => "",
        ];
    }

    public function messages():array
    {
        return [
            "slug.unique" => "This slug has already use",
        ];
    }
}