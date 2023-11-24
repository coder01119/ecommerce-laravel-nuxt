<?php

namespace App\Observers;

use App\Models\OrderPaymentMethod;

class OrderPaymentMethodObserver
{
    /**
     * Handle the OrderPaymentMethod "created" event.
     */
    public function created(OrderPaymentMethod $orderPaymentMethod): void
    {
        $woocommerce = resolve("woocommerce");

        if($woocommerce->getEnabled()){
            $order = $orderPaymentMethod->order()->first();
            if ($order->woocommerceOrder()->exists()) {
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");
    
                $woocommerce_data = array(
                    "payment" => $orderPaymentMethod,
                );
    
                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id . "/payment", $woocommerce_data, 'POST');
            }
        }
    }

    /**
     * Handle the OrderPaymentMethod "updated" event.
     */
    public function updated(OrderPaymentMethod $orderPaymentMethod): void
    {
        $woocommerce = resolve("woocommerce");
        if($woocommerce->getEnabled()){
            $order = $orderPaymentMethod->order()->first();
            if ($order->woocommerceOrder()->exists()) {
                $woocommerce_order = $order->woocommerceOrder()->first();

                $woocommerce_data = array(
                    "payment" => $orderPaymentMethod,
                );

                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id . "/payment", $woocommerce_data, 'POST');
            }
        }
    }
}