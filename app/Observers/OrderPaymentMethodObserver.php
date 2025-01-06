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

        try {
            $order = $orderPaymentMethod->order()->first();
            
            if (
                $order->is_published && $orderPaymentMethod->isDirty('payment_method_id')
            ) {
                Log::info("Order Updated For WeFact: " . $order->id . " - " . json_encode($order));
                $this->syncInvoice($order);
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("OrderObsever- Error updating WeFact: " . $th->getMessage());
        }
    }
}