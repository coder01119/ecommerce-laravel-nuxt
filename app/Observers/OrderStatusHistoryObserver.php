<?php

namespace App\Observers;

use App\Models\OrderStatusHistory;
use App\Services\EmailService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Integrations\WeFactIntegration;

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

        Log::info("OrderStatusHistoryObserver: " . json_encode($order->order_number) . " " .  $order_history->status_id . " "  . json_encode($order));

        $emailService = new EmailService();
        $weFact = new WeFactIntegration();
        // Send email to customer
        try {
            switch ($order->status->slug) {
                case 'onderweg':
                    $emailService->sendOrderEmail($order, "order-completed");

                    if ($order->shippingMethod->method->id == 2) {
                        $emailService->sendOrderEmail($order, "return-appointment-reminder");
                    }
                    break;
                case 'processing': // Verwerken
                    if ($order->is_published && $order->shippingMethod->method->id == 2) {
                        Log::info("OrderStatusHistoryObserver - Verwerken: " . json_encode($order));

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
                    break;
                case 'pickup-ready':
                    Log::info("OrderStatusHistoryObserver - pickup-ready: " . json_encode($order));
                    $emailService->sendOrderEmail($order, "pickup-appoinment-reminder");
                    break;
                case 'gecontroleerd':
                    Log::info("OrderStatusHistoryObserver - gecontroleerd: " . json_encode($order));
                    $emailService->sendOrderEmail($order, "order-gecontroleerd");
                    break;
                    // Then you need to write here new case for status. And here you need to use new method creditInvoice.
                    // To get slug of order status you can go to admin panel. For this order status is 	geannuleerd-met-kennis
                case 'geannuleerd-met-kennis':
                    Log::info("OrderStatusHistoryObserver - geannuleerd-met-kennis: " . json_encode($order));
                    $weFact->creditInvoice($order);
                    break;
                case 'Order-kinderfeestje':
                    Log::info("OrderStatusHistoryObserver - Order-kinderfeestje: " . json_encode($order));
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
