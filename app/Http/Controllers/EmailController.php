<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quote;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function index()
    {
    }

    public function getTemplate($email_slug)
    {

        switch ($email_slug) {
            case 'order-created':
                $templatePath = 'emails.order.order_created';

                if (View::exists($templatePath)) {
                    $order = Order::find(1871);
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'order-completed':
                $templatePath = 'emails.order.order_completed';
                break;
            case 'quote-created':
                $templatePath = 'emails.quote.quote_created';

                if (View::exists($templatePath)) {
                    $quote = Quote::find(1);
                    $quote->load(["products"]);

                    $template = View::make($templatePath, ['quote' => $quote])->render();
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
