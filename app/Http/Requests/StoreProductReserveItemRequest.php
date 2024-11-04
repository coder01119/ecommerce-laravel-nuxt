<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductReserveItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "start_threshold" => "",
            "end_threshold" => "",
            "rule" => "required|string",
            "reserve_name" => "required|string",
            "item_number" => "string|nullable"
        ];
    }

    public function messages(): array
    {
        return [
            "rule.required" => "You forgot to add rule",
            "reserve_name.required" => "You forgot to add reserve name",
        ];
    }
}