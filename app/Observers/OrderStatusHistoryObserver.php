<?php

namespace App\Observers;

use App\Models\OrderStatusHistory;

class OrderStatusHistoryObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(OrderStatusHistory $order_history): void
    {
        $order = $order_history->order()->first();

        $woocommerce = resolve("woocommerce");
        if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
            $woocommerce_order = $order->woocommerceOrder()->first();

            $woocommerce_data = array(
                "status" => $order->status()->first()->id,
            );

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }
    }
}