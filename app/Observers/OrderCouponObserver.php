<?php

namespace App\Observers;

use App\Models\OrderCoupon;
use App\Models\OrderItem;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class OrderCouponObserver
{
    use WeFactTrait;
    /**
     * Handle the Order "created" event.
     */
    public function created(OrderCoupon $order_coupon): void
    {
        // Log::info("OrderCoupon created: " . $order_coupon->id . " - " . json_encode($order_coupon));
        // try {
        //     $order = $order_coupon->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_coupon->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderCouponObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(OrderCoupon $order_coupon): void
    {
        // Log::info("OrderCoupon updated: " . $order_coupon->id . " - " . json_encode($order_coupon));
        // try {
        //     $order = $order_coupon->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_coupon->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderCouponObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(OrderCoupon $order_coupon): void
    {
        // Log::info("OrderCoupon deleted: " . $order_coupon->id . " - " . json_encode($order_coupon));
        // try {
        //     $order = $order_coupon->order()->first();
        //     if ($order->is_published) {
        //         $this->syncInvoice($order_coupon->order()->first());
        //     }
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     Log::error("OrderCouponObserver- Error syncing Invoice: " . $th->getMessage());
        // }
    }
}
