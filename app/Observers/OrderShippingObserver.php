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
        try {
            $order = $orderShipping->order()->first();
            
            if (
                $order->is_published && $orderShipping->isDirty('shipping_method_id')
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