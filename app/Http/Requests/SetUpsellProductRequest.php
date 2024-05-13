<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetUpsellProductRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'upsell_id' => "required|exists:products,id",
        ];
    }

    public function messages():array
    {
        return [
            "upsell_id.required" => "You forgot to fill id of upsell product",
            "upsell_id.exists" => "This product is not exists"
        ];
    }
}