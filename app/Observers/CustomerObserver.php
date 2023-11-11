<?php

namespace App\Observers;

use App\Models\Customer;

class CustomerObserver
{
    /**
     * Handle the Customer "created" event.
     */
    public function created(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "updated" event.
     */
    public function updated(Customer $customer): void
    {
        $billing_orders = $customer->billingOrders()->get();
        foreach($billing_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $billing_data = [
                    "first_name" => $customer->first_name,
                    "last_name" => $customer->last_name,
                    "email" => $customer->email,
                    "address_1" => $customer->address_1,
                    "address_2" => $customer->address_2,
                    "city" => $customer->city,
                    "state" => $customer->state,
                    "postcode" => $customer->zipcode,
                    "phone" => $customer->phone,
                ];

                $woocommerce_updated = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                    "billing" => $billing_data,
                ), 'PUT');
            }
        }

        $shipping_orders = $customer->shippingOrders()->get();
        foreach($shipping_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $shipping_data = [
                    "first_name" => $customer->first_name,
                    "last_name" => $customer->last_name,
                    "email" => $customer->email,
                    "address_1" => $customer->address_1,
                    "address_2" => $customer->address_2,
                    "city" => $customer->city,
                    "state" => $customer->state,
                    "postcode" => $customer->zipcode,
                    "phone" => $customer->phone,
                ];

                $woocommerce_updated = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                    "shipping" => $shipping_data,
                ), 'PUT');
            }
        }
    }

    /**
     * Handle the Customer "deleting" event.
     */
    public function deleting(Customer $customer): void
    {
        $billing_orders = $customer->billingOrders()->get();
        foreach($billing_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                    'force' => true
                ), 'DELETE');
                $woocommerce_order->delete();
            }
        }

        $shipping_orders = $customer->shippingOrders()->get();
        foreach($shipping_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                    'force' => true
                ), 'DELETE');
            }
        }

    }

    /**
     * Handle the Customer "restored" event.
     */
    public function restored(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "force deleted" event.
     */
    public function forceDeleted(Customer $customer): void
    {
        //
    }
}