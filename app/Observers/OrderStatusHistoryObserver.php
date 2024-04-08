<?php

namespace App\Observers;

use App\Mail\OrderCompleted;
use App\Mail\PickupReady;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderStatusHistoryObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(OrderStatusHistory $order_history): void
    {
        $order = $order_history->order()->first();
        $order->status_id = $order_history->status_id;
        $order->saveQuietly();
        $order->load('status');

        Log::info("OrderStatusHistoryObserver: " . json_encode($order->order_number) . " " . json_encode($order));

        // Send email to customer
        try {
            switch ($order->status->slug) {
                case 'onderweg':
                    Log::info("Send OrderCompleted Mail to :" . $order->shippingCustomer->email . " : " . json_encode($order));
                    // Mail::to($order->shippingCustomer->email)->send(new OrderCompleted($order));
                    break;
                case 'pickup-ready':
                    Log::info("Send PickupReady Mail to :" . $order->shippingCustomer->email . " : " . json_encode($order));
                    // Mail::to($order->shippingCustomer->email)->send(new PickupReady($order));
                    break;
                default:
                    // default case
                    break;
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::info($th->getMessage());
        }

        try {
            $woocommerce = resolve("woocommerce");
            if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
                Log::info("OrderStatusHistoryObserver: Send order status to WooCommerce: " . json_encode($order->order_number) . " " . json_encode($order->status_id));
                $woocommerce_order = $order->woocommerceOrder()->first();

                $woocommerce_data = array(
                    "status" => $order_history->status_id,
                );

                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
            }
        } catch (\Throwable $th) {
            Log::error("OrderStatusHistoryObserver- Error updating WooCommerce Order: " . $th->getMessage());
        }
    }
}
