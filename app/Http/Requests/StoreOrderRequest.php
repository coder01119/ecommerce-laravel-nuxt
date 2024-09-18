<?php

namespace App\Http\Requests;

use App\Rules\OrderDateEndRule;

class StoreOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "billing_customer_id" => "required|exists:customers,id",
            "shipping_customer_id" => "required|exists:customers,id",
            "date_start" => "required|date",
            "date_end" => [
                "required",
                "date",
                new OrderDateEndRule
            ],
            "order_number" => "nullable",
            "status_id" => "required|exists:orders_statuses,id",
            "invoice_number" => "unique:orders,invoice_number|nullable",
            "coupon_id" => "exists:coupons,id|nullable",
            "ip_address" => "ip",
            "origin" => "",
            "order_note" => "",
        ];
    }

    public function messages(): array
    {
        return [
            "billing_customer_id.required" => "You forgot to add id of billing customer",
            "shippig_customer_id.required" => "You forgot to add id of shipping customer",
            "date_start.required" => "You forgot to add start of reservation",
            "date_end.required" => "You forgot to add end of reservation",
            "status_id.required" => "You forgot to add id of status",
            "billing_customer_id.exists" => "This id is not exists",
            "shippig_customer_id.exists" => "This id is not exists",
            "status_id.exists" => "This id is not exists",
            "date_start.date" => "It has to be date",
            "date_end.date" => "It has to be date",
            "invoice_number.unique" => "This invoice number is already used",
            "coupon_id.exists" => "This coupon id is not exists",
            "ip_address.exists" => "IP address have a wrong format",
        ];
    }
}