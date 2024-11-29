<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachCouponQuoteRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "coupon_id" => "required|exists:coupons,id"
        ];
    }

    public function messages(): array
    {
        return [
            "coupon_id.exists" => "This coupon id is not exists",
            "coupon_id.required" => "The coupon id is required"
        ];
    }
}