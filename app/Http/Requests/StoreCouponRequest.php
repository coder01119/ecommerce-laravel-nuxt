<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "code" => "required|unique:coupons,code",
            "amount" => "required|numeric",
            "is_percentage" => "boolean",
            "usage_limit" => "numeric|nullable",
            'expired_at' => "date|nullable",
            "woocommerce_id" => "unique:woocommerce_coupons,coupon_id|nullable",
            "save_quietly" => "boolean"
        ];
    }

    public function messages(): array
    {
        return [
            "code.required" => "You forgot to write coupon`s code",
            'code.unique' => "This code is already used",
            "amount.required" => "You forgot to write coupon`s amount",
            "amount.numeric" => "Coupon`s amount should be numeric",
            "is_percentage.boolean" => "The attribute is_precentage should be boolean",
            "usage_limit.numeric" => "Coupon`s usage limit should be numeric",
            "expired_at.date" => "Coupon`s experied date should be date",
            "woocommerce_id.unique" => "This woocommerce id is already used"
        ];
    }
}