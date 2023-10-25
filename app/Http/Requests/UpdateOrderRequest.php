<?php

namespace App\Http\Requests;

class UpdateOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "billing_customer_id" => "exists:customers,id",
            "shipping_customer_id" => "exists:customers,id",
            "date_start" => "date",
            "date_end" => "date",
            "status_id" => "exists:orders_statuses,id",
            "order_number" => ""
        ];
    }

    public function messages() : array
    {
        return [
            "billing_customer_id.exists" => "This id is not exists",
            "shippig_customer_id.exists" => "This id is not exists",
            "status_id.exists" => "This id is not exists",
            "date_start.date" => "It has to be date",
            "date_end.date" => "It has to be date",
        ];
    }
}