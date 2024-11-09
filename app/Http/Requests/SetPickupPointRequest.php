<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetPickupPointRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "pickup_point" => "json|nullable"
        ];
    }

    public function messages()
    {
        return [
            "pickup_point.json" => "The data should be json"
        ];
    }
}