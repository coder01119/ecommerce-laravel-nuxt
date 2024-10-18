<?php

namespace App\Observers;

use App\Integrations\SjoeffIntegration;
use App\Models\Order;
use App\Services\EmailService;
use App\Traits\WeFactTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;

class OrderObserver
{

    use WeFactTrait;

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        Log::info("Order updated: " . $order->id . " - " . json_encode($order));
        try {
            if ($order->isDirty('is_published') && $order->is_published) {
                Log::info("Order Published" . $order->id);

                $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                if (isset($order->shippingMethod->data)) {
                    $order->shippingMethod->data = json_decode($order->shippingMethod->data);
                }

                try {
                    $emailService = new EmailService();
                    $emailService->sendOrderEmail($order, "order-created");
                    $emailService->sendOrderEmail($order, "order-created-admin");

                    // Verwerken
                    if ($order->shippingMethod->method->id == 2) {
                        Log::info("Order Published: Verwerken" . $order->id);

                        $today = Carbon::today();
                        // Get date from order.date_start
                        $date_start = Carbon::parse($order->date_start);
                        // Get 7 days before of date_start
                        $sevenDaysLater = $date_start->subDays(7);

                        Log::info(
                            "Send email pickup-appoinment in OrderStatusHistoryObserver",
                            ['sevenDaysLater' => $sevenDaysLater, 'date_start' => $date_start, 'today' => $today]
                        );

                        // Check if the today is between 7 days before of date_start and today, need to send email pickup-appoinment
                        if ($today->between($sevenDaysLater, $date_start)) {
                            $emailService->sendOrderEmail($order, "pickup-appoinment");
                        }
                    }
                } catch (\Throwable $th) {
                    Log::error("OrderObsever- Error sending OrderCreated Mail: " . $th->getMessage());
                }

                $sjoeffIntegration = new SjoeffIntegration();
                $sjoeffIntegration->sendPackage($order);
            }
        } catch (Exception $e) {
            Log::error("OrderObsever- Error sending OrderCreated Mail: " . $e->getMessage());
        }

        try {
            if (
                $order->is_published && $order->isDirty('is_published')
            ) {
                Log::info("Order Updated For WeFact: " . $order->id . " - " . json_encode($order));
                $this->syncInvoice($order);
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("OrderObsever- Error updating WeFact: " . $th->getMessage());
        }

        try {
            $woocommerce = resolve("woocommerce");
            if ($woocommerce->getEnabled() == true && $order->woocommerceOrder()->exists()) {
                $woocommerce_order = $order->woocommerceOrder()->first();

                $woocommerce_data = array(
                    "date_start" => $order->date_start,
                    "date_end" => $order->date_end,
                    "order_note" => $order->order_note
                );

                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
            }
        } catch (Exception $e) {
            Log::error("OrderObsever- Error updating WooCommerce Order: " . $e->getMessage());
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

            try {
                $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(), 'DELETE');
            } catch (Exception $e) {
            }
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

            try {
                $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, array(
                    "status" => $order->status()->first()->id
                ), 'POST');
            } catch (Exception $e) {
            }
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

            try {
                $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                    "force" => true
                ), 'DELETE');
            } catch (Exception $e) {
            }
        }
    }
}
