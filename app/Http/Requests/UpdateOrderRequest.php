<?php

namespace App\Http\Requests;

use App\Rules\OrderDateEndRule;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $order_id = null;

        if($this->route("order")){
            $order_id = $this->route("order")->id;
        }

        return [
            "billing_customer_id" => "exists:customers,id",
            "shipping_customer_id" => "exists:customers,id",
            "date_start" => "date",
            "date_end" => [
                "date",
                new OrderDateEndRule
            ],
            "order_number" => "",
            "status_id" => "exists:orders_statuses,id",
            "invoice_number" => [
                "nullable",
                Rule::unique("orders", "invoice_number")->ignore($order_id),
            ],
            "order_note" => "",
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
            "invoice_number.unique" => "This invoice number is already used",
        ];
    }
}