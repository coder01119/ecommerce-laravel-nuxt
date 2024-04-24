<?php


namespace App\Services;

use App\Mail\MissingPaymentInvoice;
use App\Mail\OrderCompleted;
use App\Mail\OrderCreated;
use App\Mail\OrderCreatedAdmin;
use App\Mail\PickupReady;
use App\Mail\ReturnItems;
use App\Models\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendOrderEmail(Order $order, $slug)
    {
        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

        if (isset($order->shippingMethod->data)) {
            $order->shippingMethod->data = json_decode($order->shippingMethod->data);
        }

        $html = view('templates.invoice.invoice_template', compact('order'))->render();
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();
        $pdf = $dompdf->output();


        $receiver = $order->billingCustomer->email;

        switch ($slug) {
            case "order-created":
                Mail::to($receiver)->send(new OrderCreated($order, $pdf));
                break;
            case "order-created-admin":
                Mail::to("reserveringen@huurbijdaniek.nl")->send(new OrderCreatedAdmin($order, $pdf));
                break;
            case "order-completed-postnl":
                Mail::to($receiver)->send(new OrderCompleted($order));
                break;
            case "order-completed-other":
                Mail::to($receiver)->send(new OrderCompleted($order));
                break;
            case "missing-payment":
                Mail::to($receiver)->send(new MissingPaymentInvoice($order, $pdf));
                break;
            case "pickup-ready":
                Mail::to($receiver)->send(new PickupReady($order));
                break;
            case "return-items":
                Mail::to($receiver)->send(new ReturnItems($order));
                break;
            default:
                break;
        }
    }
}
