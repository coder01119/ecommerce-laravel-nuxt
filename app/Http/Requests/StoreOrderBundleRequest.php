<?php

namespace App\Http\Requests;

class StoreOrderBundleRequest extends BaseRequest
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
            'total.decimal' => "The total has to be in decimal",
            'bundle_id.exists' => "This bundle id is not exists",
        ];
    }
}
