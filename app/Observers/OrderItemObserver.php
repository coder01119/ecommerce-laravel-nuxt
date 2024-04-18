<?php

namespace App\Observers;

use App\Models\OrderItem;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class OrderItemObserver
{
    use WeFactTrait;
    /**
     * Handle the Order "created" event.
     */
    public function created(OrderItem $order_item): void
    {
        // Log::info("OrderItem created: " . $order_item->id . " - " . json_encode($order_item));
        // try {
        //     $order = $order_item->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_item->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderItemObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(OrderItem $order_item): void
    {
        // Log::info("OrderItem updated: " . $order_item->id . " - " . json_encode($order_item));
        // try {
        //     $order = $order_item->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_item->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderItemObserver- Error syncing Invoice: " . $th->getMessage());
        // }

        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled()) {
                $order = $order_item->order()->first();

                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();
                    $woocommerce = resolve("woocommerce");

                    $woocommerce_data = array(
                        "items" => array($order_item->load("parent", "product"))
                    );

                    $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("OrderItemObserver- Error updating WooCommerce Order: " . $th->getMessage());
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleting(OrderItem $order_item): void
    {
        // Log::info("OrderItem deleted: " . $order_item->id . " - " . json_encode($order_item));
        // try {
        //     $order = $order_item->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_item->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderItemObserver- Error syncing Invoice: " . $th->getMessage());
        // }

        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled()) {
                $order = $order_item->order()->first();

                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();
                    $woocommerce = resolve("woocommerce");

                    $woocommerce_data = array(
                        "items" => array($order_item->load("parent", "product")),
                        "items_action" => "delete"
                    );

                    $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("OrderItemObserver- Error updating WooCommerce Order: " . $th->getMessage());
        }
    }
}
