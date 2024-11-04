<?php

namespace App\Observers;

use App\Models\OrderPaymentMethod;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class OrderPaymentMethodObserver
{
    use WeFactTrait;
    /**
     * Handle the OrderPaymentMethod "created" event.
     */
    public function created(OrderPaymentMethod $orderPaymentMethod): void
    {
        // try {
        //     $order = $orderPaymentMethod->order()->first();
        //     if ($order->is_published) {
        //         Log::info("orderPaymentMethod created: " . $orderPaymentMethod->id . " - " . json_encode($orderPaymentMethod));
        //         $this->syncInvoice($orderPaymentMethod->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     Log::error("OrderPaymentMethodObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }

    /**
     * Handle the OrderPaymentMethod "updated" event.
     */
    public function updated(OrderPaymentMethod $orderPaymentMethod): void
    {
        Log::info("orderPaymentMethod updated: " . $orderPaymentMethod->id . " - " . json_encode($orderPaymentMethod));

        try {
            if ($orderPaymentMethod->isDirty('paid')) {
                $order = $orderPaymentMethod->order()->first();
                if ($order->is_published) {
                    if ($orderPaymentMethod->paid == 1) {
                        Log::info("orderPaymentMethod updated: Paid ");
                        $this->markInvoiceAsPaid($order);

                        // Check if the order is fully paid
                        $order = $orderPaymentMethod->order()->first();
                        $order->status_id = 3;
                        $order->save();
                        Log::info("Order status updated to Paid", ['order_id' => $order->id]);
                    } else {
                        Log::info("orderPaymentMethod updated: Not Paid ");
                        $this->markInvoiceAsUnpaid($order);
                    }
                }
            }
        } catch (\Throwable $th) {
            Log::error("OrderPaymentMethodObserver- Error syncing Invoice: " . $th->getMessage());
        }

        // try {
        //     $order = $orderPaymentMethod->order()->first();
        //     if ($order->is_published) {
        //         Log::info("orderPaymentMethod updated: " . $orderPaymentMethod->id . " - " . json_encode($orderPaymentMethod));
        //         $this->syncInvoice($orderPaymentMethod->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     Log::error("OrderPaymentMethodObserver- Error syncing Invoice: " . $th->getMessage());
        // }

        $woocommerce = resolve("woocommerce");
        if ($woocommerce->getEnabled()) {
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
