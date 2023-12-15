<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        try {
            //code...
            // Mail::to("be1512t6@gmail.com")->send(new \App\Mail\OrderCompleted($order));

            switch ($order->status->slug) {
                case 'A':
                    // do something for case A
                    break;
                case 'B':
                    // do something for case B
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
                "date_start" => $order->date_start,
                "date_end" => $order->date_end,
                "order_note" => $order->order_note
            );

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleting(Order $order): void
    {
        $woocommerce = resolve("woocommerce");
        if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
            $woocommerce_order = $order->woocommerceOrder()->first();

            $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(), 'DELETE');
        }
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        $woocommerce = resolve("woocommerce");
        if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
            $woocommerce_order = $order->woocommerceOrder()->first();

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, array(
                "status" => $order->status()->first()->id
            ), 'POST');
        }
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleting(Order $order): void
    {
        $woocommerce = resolve("woocommerce");
        if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
            $woocommerce_order = $order->woocommerceOrder()->first();

            $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                "force" => true
            ), 'DELETE');
        }
    }
}
