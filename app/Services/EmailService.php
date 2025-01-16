<?php


namespace App\Services;

use App\Mail\ContactUs;
use App\Mail\MissingItems;
use App\Mail\MissingPaymentInvoice;
use App\Mail\OrderCompleted;
use App\Mail\OrderCreated;
use App\Mail\OrderCreatedAdmin;
use App\Mail\OrderGecontroleerd;
use App\Mail\PickupAppoinment;
use App\Mail\PickupAppoinmentReminder;
use App\Mail\QuoteCreated;
use App\Mail\ReturnAppointmentReminder;
use App\Mail\ReturnItems;
use App\Models\Order;
use App\Models\OrderEmailHistory;
use App\Traits\OrderTrait;
use App\Traits\WeFactTrait;
use Carbon\Carbon;
// use Dompdf\Dompdf;
// use Dompdf\Options;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    use WeFactTrait, OrderTrait;

    public function sendForceOrderEmail(Order $order, $slug)
    {
        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

        // If Order is created before May 1st, we don't send email
        $cutOffDate = Carbon::createFromDate(2024, 05, 01); // Adjust the year as necessary
        if ($order->created_at->lt($cutOffDate)) {
            Log::info("Order created before May 1st, not sending email for order number: " . $order->order_number);
            return;
        }

        if (isset($order->shippingMethod->data)) {
            $order->shippingMethod->data = json_decode($order->shippingMethod->data);
        }

        $receiver = $order->billingCustomer->email;

        switch ($slug) {
            case "order-created":
                $invoice = $this->downloadInvoice($order);
                $pdf = base64_decode($invoice['Base64']);
                Mail::to($receiver)->send(new OrderCreated($order, $pdf));
                Log::info("Send OrderCreated Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-created",
                    "name" => 'Order Created',
                    "receiver" => $receiver
                ]);

                break;

            case "order-created-admin":
                $invoice = $this->downloadInvoice($order);
                $invoice_pdf = base64_decode($invoice['Base64']);
                
                $packing_slip = $this->generatePackingSlipDomPDF($order);
                $packing_slip_pdf = base64_decode($packing_slip->output());

                $receiver = "ilia.gumeniuk2018@gmail.com";

                Mail::to($receiver)->send(new OrderCreatedAdmin($order, $invoice_pdf, $packing_slip_pdf));
                Log::info("Send OrderCreatedAdmin Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-created-admin",
                    "name" => 'Order Created Admin',
                    "receiver" => $receiver
                ]);

                break;

            case "order-completed-postnl":
            case "order-completed-afhalen":
            case "order-completed-other":
            case "order-completed":
                Mail::to($receiver)->send(new OrderCompleted($order));
                Log::info("Send OrderCompleted Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-completed",
                    "name" => 'Order Completed',
                    "receiver" => $receiver
                ]);

                break;

            case "return-appointment-reminder":
                Mail::to($receiver)->send(new ReturnAppointmentReminder($order));
                Log::info("Send ReturnAppointmentReminder Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "return-appointment-reminder",
                    "name" => 'Return Appointment Reminder',
                    "receiver" => $receiver
                ]);

                break;

            case "order-gecontroleerd":
                Mail::to($receiver)->bcc("huurnu.nl+20091983d6@invite.trustpilot.com")->send(new OrderGecontroleerd($order));
                Log::info("Send OrderGecontroleerd Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-gecontroleerd",
                    "name" => 'Order Gecontroleerd',
                    "receiver" => $receiver
                ]);

                break;

            case "missing-payment":
                $invoice = $this->downloadInvoice($order);
                $pdf = base64_decode($invoice['Base64']);

                Mail::to($receiver)->send(new MissingPaymentInvoice($order, $pdf));
                Log::info("Send MissingPayment Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "missing-payment",
                    "name" => 'Missing Payment',
                    "receiver" => $receiver
                ]);

                break;

            case "pickup-appoinment-reminder":
                Mail::to($receiver)->send(new PickupAppoinmentReminder($order));
                Log::info("Send PickupAppoinmentReminder Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "pickup-appoinment-reminder",
                    "name" => 'Pickup Appoinment Reminder',
                    "receiver" => $receiver
                ]);

                break;

            case "pickup-appoinment":
                Mail::to($receiver)->send(new PickupAppoinment($order));
                Log::info("Send PickupAppoinment Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "pickup-appoinment",
                    "name" => 'Pickup Appoinment',
                    "receiver" => $receiver
                ]);

                break;

            case "return-items":
                Mail::to($receiver)->send(new ReturnItems($order));
                Log::info("Send ReturnItems Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "return-items",
                    "name" => 'Return Items',
                    "receiver" => $receiver
                ]);

                break;

            default:
                break;
        }
    }

    public function sendOrderEmail(Order $order, $slug)
    {
        if(OrderEmailHistory::where("order_id", $order->id)->where('slug', $slug)->exists()){
            return false;
        }

        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

        // If Order is created before May 1st, we don't send email
        $cutOffDate = Carbon::createFromDate(2024, 05, 01); // Adjust the year as necessary
        if ($order->created_at->lt($cutOffDate)) {
            Log::info("Order created before May 1st, not sending email for order number: " . $order->order_number);
            return;
        }

        if (isset($order->shippingMethod->data)) {
            $order->shippingMethod->data = json_decode($order->shippingMethod->data);
        }

        $receiver = $order->billingCustomer->email;

        switch ($slug) {
            case "order-created":
                $invoice = $this->downloadInvoice($order);
                $pdf = base64_decode($invoice['Base64']);
                Mail::to($receiver)->send(new OrderCreated($order, $pdf));
                Log::info("Send OrderCreated Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-created",
                    "name" => 'Order Created',
                    "receiver" => $receiver
                ]);

                break;

            case "order-created-admin":
                $invoice = $this->downloadInvoice($order);
                $invoice_pdf = base64_decode($invoice['Base64']);

                $packing_slip = $this->generatePackingSlipDomPDF($order);
                $packing_slip_pdf = base64_decode($packing_slip->output());

                $receiver = "reserveringen@huurnu.nl";

                Mail::to($receiver)->send(new OrderCreatedAdmin($order, $invoice_pdf, $packing_slip_pdf));
                Log::info("Send OrderCreatedAdmin Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-created-admin",
                    "name" => 'Order Created Admin',
                    "receiver" => $receiver
                ]);

                break;

            case "order-completed-postnl":
            case "order-completed-afhalen":
            case "order-completed-other":
            case "order-completed":
                Mail::to($receiver)->send(new OrderCompleted($order));
                Log::info("Send OrderCompleted Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-completed",
                    "name" => 'Order Completed',
                    "receiver" => $receiver
                ]);

                break;

            case "return-appointment-reminder":
                Mail::to($receiver)->send(new ReturnAppointmentReminder($order));
                Log::info("Send ReturnAppointmentReminder Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "return-appointment-reminder",
                    "name" => 'Return Appointment Reminder',
                    "receiver" => $receiver
                ]);

                break;

            case "order-gecontroleerd":
                Mail::to($receiver)->bcc("huurnu.nl+20091983d6@invite.trustpilot.com")->send(new OrderGecontroleerd($order));
                Log::info("Send OrderGecontroleerd Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "order-gecontroleerd",
                    "name" => 'Order Gecontroleerd',
                    "receiver" => $receiver
                ]);

                break;

            case "missing-payment":
                $invoice = $this->downloadInvoice($order);
                $pdf = base64_decode($invoice['Base64']);

                Mail::to($receiver)->send(new MissingPaymentInvoice($order, $pdf));
                Log::info("Send MissingPayment Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "missing-payment",
                    "name" => 'Missing Payment',
                    "receiver" => $receiver
                ]);

                break;

            case "pickup-appoinment-reminder":
                Mail::to($receiver)->send(new PickupAppoinmentReminder($order));
                Log::info("Send PickupAppoinmentReminder Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "pickup-appoinment-reminder",
                    "name" => 'Pickup Appoinment Reminder',
                    "receiver" => $receiver
                ]);

                break;

            case "pickup-appoinment":
                Mail::to($receiver)->send(new PickupAppoinment($order));
                Log::info("Send PickupAppoinment Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "pickup-appoinment",
                    "name" => 'Pickup Appoinment',
                    "receiver" => $receiver
                ]);

                break;

            case "return-items":
                Mail::to($receiver)->send(new ReturnItems($order));
                Log::info("Send ReturnItems Mail to " . $receiver . " : "   . json_encode($order->order_number));

                OrderEmailHistory::create([
                    "order_id" => $order->id,
                    "slug" => "return-items",
                    "name" => 'Return Items',
                    "receiver" => $receiver
                ]);

                break;

            default:
                break;
        }
    }

    public function sendMissingItemsEmail(Order $order, $missing_items)
    {
        $receiver = $order->billingCustomer->email;

        Mail::to($receiver)->send(new MissingItems($order, $missing_items));
        Log::info("Send MissingItems Mail to {$receiver} : "   . json_encode($missing_items));

        OrderEmailHistory::create([
            "order_id" => $order->id,
            "slug" => "missing-items",
            "name" => 'Missing items',
            "receiver" => $receiver
        ]);
    }

    // Send Email To Admin that is from Contact US
    public function sendContactUsEmail($data)
    {
        Mail::to("reserveringen@huurbijdaniek.nl")->send(new ContactUs($data));
        Log::info("Send ContactUs Mail to reserveringen@huurbijdaniek.nl : "   . json_encode($data));
    }

    public function sendQuoteEmail($quote, $slug)
    {
        $receiver = $quote->email;

        switch ($slug) {
            case "quote-created":
                Mail::to($receiver)->send(new QuoteCreated($quote));
                Log::info("Send QuoteCreated Mail to " . $receiver . " : "   . json_encode($quote->id));
                break;
            default:
                break;
        }
    }
}