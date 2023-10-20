<?php

namespace App\Http\Requests;

class GetOrderVolumeByDateRequest extends BaseRequest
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
            "slug" => "required|string"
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
            "end.required" => "The end date is required",
            "slug.required" => "The slug id is required"
        ];
    }
}
