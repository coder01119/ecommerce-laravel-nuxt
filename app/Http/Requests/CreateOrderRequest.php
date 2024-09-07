<?php

namespace App\Http\Requests;

class CreateOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // GENERAL RULES
        $rules = [
            "billing_customer" => "required|array",
            "shipping_customer" => "required|array",
            "order" => "required|array",
            "order_items" => "required|array",
            "shipping_method" => "required|array",
            "payment_method" => "required|array",
            "coupons" => "array",
        ];

        // RULES FOR BILLING CUSTOMER
        $billing_customer_rules = [
            'billing_customer.first_name' => "required|string",
            'billing_customer.last_name' => "required|string",
            'billing_customer.email' => "required|email",
            'billing_customer.address_1' => "required|string",
            'billing_customer.address_2' => "",
            'billing_customer.city' => "required|string",
            'billing_customer.zipcode' => "required|regex:/^[0-9]{4} ?[A-Za-z]{2}$/i",
            'billing_customer.state' => "string|nullable",
            'billing_customer.company' => "string|nullable",
            'billing_customer.phone' => 'required'
        ];

        // RULES FOR SHIPPING CUSTOMER
        $shipping_customer_rules = [
            'shipping_customer.first_name' => "required|string",
            'shipping_customer.last_name' => "required|string",
            'shipping_customer.email' => "required|email",
            'shipping_customer.address_1' => "required|string",
            'shipping_customer.address_2' => "",
            'shipping_customer.city' => "required|string",
            'shipping_customer.zipcode' => "required|regex:/^[0-9]{4} ?[A-Za-z]{2}$/i",
            'shipping_customer.state' => "string|nullable",
            'shipping_customer.company' => "string|nullable",
            'shipping_customer.phone' => 'required'
        ];

        // RULES FOR ORDER
        $order_rules = [
            "order.date_start" => "required|date",
            "order.date_end" => "required|date",
            "order.order_number" => "nullable",
            "order.status_id" => "required|exists:orders_statuses,id",
            "order.invoice_number" => "unique:orders,invoice_number|nullable",
            "order.order_note" => "",
            "order.coupon_id" => "exists:coupons,id|nullable",
            "order.ip_address" => "ip",
            "order.origin" => ""
        ];

        // RULES FOR ORDER ITEMS
        $order_items_rules = [
            'order_items.*.product_id' => "required|exists:products,id|nullable",
            'order_items.*.quantity' => "required|integer",
            'order_items.*.children' => "array",
            'order_items.*.children.*.product_id' => "required|exists:products,id|nullable",
            'order_items.*.children.*.quantity' => "required|integer",
        ];

        // RULES FOR SHIPPING METHOD
        $shipping_rules = [
            "shipping_method.shipping_method_id" => "required|exists:shipping_methods,id",
            "shipping_method.data" => "json|nullable"
        ];

        // RULES FOR PAYMENT METHOD
        $payment_rules = [
            "payment_method.payment_method_id" => "required|exists:payment_methods,id",
            "payment_method.transaction_id" => "",
            "payment_method.paid" => "boolean"
        ];

        // RULES FOR COUPONS
        $coupons_rules = [
            "coupons.*" => "required|exists:coupons,id",
        ];

        return array_merge(
            $rules, 
            $billing_customer_rules, 
            $shipping_customer_rules, 
            $order_rules,
            $order_items_rules,
            $shipping_rules,
            $payment_rules,
            $coupons_rules
        );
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
            "ip_address.exists" => "IP address have a wrong format"
        ];
    }
}