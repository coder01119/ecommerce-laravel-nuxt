<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteBundleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'bundle_id' => "required|exists:bundles,id",
            'quantity' => "required|integer",
        ];
    }

    public function messages(): array
    {
        return [
            'bundle_id.required' => "The bundle id is required",
            'quantity.required' => "The quantity is required",
            'bundle_id.exists' => "This bundle id is not exists",
        ];
    }
}