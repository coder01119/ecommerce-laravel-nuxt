<?php

namespace App\Observers;

use App\Integrations\SjoeffIntegration;
use App\Mail\OrderCreated;
use App\Mail\OrderCreatedAdmin;
use App\Models\Order;
use App\Traits\WeFactTrait;
use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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
                    $html = view('templates.invoice.invoice_template', compact('order'))->render();
                    $options = new Options();
                    $options->set('isRemoteEnabled', true);
                    $dompdf = new Dompdf($options);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->loadHtml($html);
                    $dompdf->render();
                    $pdf = $dompdf->output();

                    // Wefact Invoice System
                    // $invoice = $this->downloadInvoice($order);
                    // $pdf = base64_decode($invoice['Base64']);

                    Log::info("Send OrderCreated Mail to " . $order->billingCustomer->email . " : "   . json_encode($order));
                    Mail::to($order->billingCustomer->email)->send(new OrderCreated($order, $pdf));
                    // Mail::to("be1512t6@gmail.com")->send(new OrderCreated($order, $pdf));

                    Log::info("Send OrderCreatedAdmin Mail to reserveringen@huurbijdaniek.nl" . " : "   . json_encode($order));
                    Mail::to("reserveringen@huurbijdaniek.nl")->send(new OrderCreatedAdmin($order, $pdf));
                    // Mail::to("be1512t6@gmail.com")->send(new OrderCreatedAdmin($order, $pdf));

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
                $order->is_published &&
                (
                    $order->isDirty('is_published')
                    // $order->isDirty('billing_customer_id')
                    // || $order->isDirty('date_end')
                    // || $order->isDirty('date_start')
                    // || $order->isDirty('order_note')
                )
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
