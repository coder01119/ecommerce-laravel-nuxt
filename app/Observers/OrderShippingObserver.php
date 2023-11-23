<?php

namespace App\Observers;

use App\Models\OrderShipping;
use Illuminate\Support\Facades\Log;

class OrderShippingObserver
{
    /**
     * Handle the OrderShipping "created" event.
     */
    public function created(OrderShipping $orderShipping): void
    {
        $woocommerce = resolve("woocommerce");

        if($woocommerce->getEnabled()){
            $order = $orderShipping->order()->first();
            if ($order->woocommerceOrder()->exists()) {
                $woocommerce_order = $order->woocommerceOrder()->first();
    
                $woocommerce_data = array(
                    "shipping" => $orderShipping,
                );
    
                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id . "/shipping", $woocommerce_data, 'POST');
            }
        }
    }

    /**
     * Handle the OrderShipping "updated" event.
     */
    public function updated(OrderShipping $orderShipping): void
    {
        $woocommerce = resolve("woocommerce");

        if($woocommerce->getEnabled()){
            $order = $orderShipping->order()->first();
            if ($order->woocommerceOrder()->exists()) {
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $woocommerce_data = array(
                    "shipping" => $orderShipping->load("method"),
                );

                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id . "/shipping", $woocommerce_data, 'POST');
            }
        }
    }
}