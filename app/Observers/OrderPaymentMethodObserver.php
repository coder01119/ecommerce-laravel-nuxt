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

    /**
     * Handle the OrderPaymentMethod "updated" event.
     */
    public function updated(OrderPaymentMethod $orderPaymentMethod): void
    {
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

    /**
     * Handle the OrderPaymentMethod "deleted" event.
     */
    public function deleted(OrderPaymentMethod $orderPaymentMethod): void
    {
        //
    }

    /**
     * Handle the OrderPaymentMethod "restored" event.
     */
    public function restored(OrderPaymentMethod $orderPaymentMethod): void
    {
        //
    }

    /**
     * Handle the OrderPaymentMethod "force deleted" event.
     */
    public function forceDeleted(OrderPaymentMethod $orderPaymentMethod): void
    {
        //
    }
}