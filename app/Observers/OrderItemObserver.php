<?php

namespace App\Observers;

use App\Models\OrderItem;

class OrderItemObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(OrderItem $order_item): void
    {
        $order = $order_item->order()->first();

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item->load("parent")),
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(OrderItem $order_item): void
    {
        $order = $order_item->order()->first();

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item)
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleting(OrderItem $order_item): void
    {
        $order = $order_item->order()->first();

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item),
                "items_action" => "delete"
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }

    }
}