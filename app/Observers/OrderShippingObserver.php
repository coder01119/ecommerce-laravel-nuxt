<?php

namespace App\Observers;

use App\Models\OrderShipping;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class OrderShippingObserver
{
    use WeFactTrait;
    /**
     * Handle the OrderShipping "created" event.
     */
    public function created(OrderShipping $orderShipping): void
    {
        // try {
        //     $order = $orderShipping->order()->first();
        //     if ($order->is_published) {
        //         Log::info("OrderShipping created: " . $orderShipping->id . " - " . json_encode($orderShipping));
        //         $this->syncInvoice($orderShipping->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     Log::error("OrderShippingObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }

    /**
     * Handle the OrderShipping "updated" event.
     */
    public function updated(OrderShipping $orderShipping): void
    {
        // try {
        //     $order = $orderShipping->order()->first();
        //     if ($order->is_published) {
        //         Log::info("OrderShipping updated: " . $orderShipping->id . " - " . json_encode($orderShipping));
        //         $this->syncInvoice($orderShipping->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     Log::error("OrderShippingObserver- Error syncing Invoice: " . $th->getMessage());
        // }

        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled()) {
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
        } catch (\Throwable $th) {
            Log::error("OrderShippingObserver- Error updating WooCommerce Order: " . $th->getMessage());
        }
    }
}
