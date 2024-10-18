<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quote;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function index() {}

    public function getTemplate($email_slug)
    {

        switch ($email_slug) {
            case 'order-created':
                $templatePath = 'emails.order.order_created';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['processing', 'pending_payment', "on-hold"]);
                    })->first();

                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'order-created-admin':
                $templatePath = 'emails.order.order_created_admin';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['processing', 'pending_payment', "on-hold"]);
                    })->first();

                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    if (isset($order->shippingMethod->data)) {
                        $order->shippingMethod->data = json_decode($order->shippingMethod->data);
                    }
                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'order-completed-postnl':
                $templatePath = 'emails.order.order_completed';

                if (View::exists($templatePath)) {

                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->whereHas('shippingMethod', function ($query) {
                        $query->whereHas('method', function ($query) {
                            $query->where('id', 3);
                        });
                    })->first();

                    if ($order) {
                        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);
                        $template = View::make($templatePath, ['order' => $order])->render();
                        return response()->json(['template' => $template]);
                    }
                }
                break;
            case "order-onderweg-afhalen":
                $templatePath = 'emails.order.order_completed';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->whereHas('shippingMethod', function ($query) {
                        $query->whereHas('method', function ($query) {
                            $query->where('id', 2);
                        });
                    })->first();

                    if ($order) {
                        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);
                        $template = View::make($templatePath, ['order' => $order])->render();
                        return response()->json(['template' => $template]);
                    }
                }
                break;
            case 'order-completed-other':
                $templatePath = 'emails.order.order_completed';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->whereHas('shippingMethod', function ($query) {
                        $query->whereDoesntHave('method', function ($query) {
                            $query->whereIn('id', [3, 2]);
                        });
                    })->first();

                    if ($order) {
                        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);
                        $template = View::make($templatePath, ['order' => $order])->render();
                        return response()->json(['template' => $template]);
                    }
                }
                break;
            case 'return-appointment-reminder':
                $templatePath = 'emails.order.return_appointment_reminder';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->first();
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }

                break;
            case 'order-gecontroleerd':
                $templatePath = 'emails.order.order_gecontroleerd';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['gecontroleerd']);
                    })->first();

                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'missing-payment':
                $templatePath = 'emails.order.missing_payment_invoice';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['processing', 'pending_payment', "on-hold"]);
                    })->first();

                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'quote-created':
                $templatePath = 'emails.quote.quote_created';

                if (View::exists($templatePath)) {
                    $quote = Quote::orderBy('created_at', 'desc')->first();

                    $template = View::make($templatePath, ['quote' => $quote])->render();
                    return response()->json(['template' => $template]);
                }

                break;
            case 'confirm-quote-request':
                $templatePath = 'emails.quote.confirm_quote_request';

                if (View::exists($templatePath)) {
                    // Find one quote is latest created_at date
                    $quote = Quote::orderBy('created_at', 'desc')->first();

                    $template = View::make($templatePath, ['quote' => $quote])->render();
                    return response()->json(['template' => $template]);
                }

                break;
            case 'interested-in-product':
                $templatePath = 'emails.product.interested_in_product';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->first();
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);


                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }

                break;

            case 'pickup-appoinment-reminder':
                $templatePath = 'emails.order.pickup_appoinment_reminder';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->first();
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }

                break;

            case 'pickup-appoinment':
                $templatePath = 'emails.order.pickup_appoinment';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['processing']);
                    })->first();
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }

                break;

            case 'return-items':
                $templatePath = 'emails.order.return_items';

                if (View::exists($templatePath)) {
                    $order = Order::whereHas('status', function ($query) {
                        $query->whereIn('slug', ['onderweg']);
                    })->first();
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }

                break;
                // Add more cases for other email templates as needed
            default:
                return response()->json(['error' => 'Template not found'], 404);
        }

        return response()->json(['error' => 'Template not found'], 404);
    }
}
