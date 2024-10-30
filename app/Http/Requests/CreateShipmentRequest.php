<?php

namespace App\Http\Requests;


class CreateShipmentRequest extends BaseRequest
{
   /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "is_return" => "boolean",
            "count_labels" => "integer"
        ];
    }

    public function messages(): array
    {
        return [
            "is_return.boolean" => "The attribute is_return has to be bool",
        ];
    }
}