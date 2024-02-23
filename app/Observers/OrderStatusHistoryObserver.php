<?php

namespace App\Observers;

use App\Mail\OrderCompleted;
use App\Mail\OrderCreated;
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
        Log::info("OrderStatusHistoryObserver: " . json_encode($order->order_number) . " " . json_encode($order->status_id));

        // Send email to customer
        try {
            switch ($order->status->slug) {
                case 'onderweg':
                    Log::info("Send OrderCompleted Mail: " . json_encode($order));
                    Mail::to("be1512t6@gmail.com")->send(new OrderCompleted($order));
                    break;
                    // case 'processing':
                    //     Log::info("Send OrderCreated Mail: " . json_encode($order));
                    //     Mail::to("be1512t6@gmail.com")->send(new OrderCreated($order));
                    //     break;
                case 'pickup-ready':
                    Log::info("Send PickupReady Mail: " . json_encode($order));
                    Mail::to("daniek@huurbijdaniek.nl")->send(new PickupReady($order));
                    break;
                default:
                    // default case
                    break;
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::info($th->getMessage());
        }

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
