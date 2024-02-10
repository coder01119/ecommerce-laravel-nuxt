<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCouponRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $coupon_id = null;

        if($this->route("coupon")){
            $coupon_id = $this->route("coupon")->id;
        }

        return [
            "code" => [
                Rule::unique("coupons", "code")->ignore($coupon_id)
            ],
            "amount" => "numeric",
            "is_percentage" => "boolean",
            "usage_limit" => "numeric|nullable",
            'expired_at' => "date|nullable",
            "save_quietly" => "boolean"
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => "This code is already used",
            "amount.numeric" => "Coupon`s amount should be numeric",
            "is_percentage.boolean" => "The attribute is_precentage should be boolean",
            "usage_limit.numeric" => "Coupon`s usage limit should be numeric",
            "expired_at.date" => "Coupon`s experied date should be date",
        ];
    }
}