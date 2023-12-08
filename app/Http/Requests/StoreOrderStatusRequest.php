<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderStatusRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "slug" => "required|unique:orders_statuses,slug",
            "name" => "required",
            "color" => "",
            "show_in_calendar" => ""
        ];
    }

    public function messages(): array
    {
        return [
            "slug.required" => "A slug is required",
            "name.required" => "A name is required",
            "slug.unique" => "This slug is already used"
        ];
    }
}
