<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class GetProductVolumeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "start" => "required|date",
            "end" => "required|date",
            "product_id" => "required",
            "product_type" => ["required", Rule::in(['product', 'bundle'])]
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function messages(): array
    {
        return [
            "start.required" => "The start date is required",
            "end.required" => "The end date is required"
        ];
    }
}