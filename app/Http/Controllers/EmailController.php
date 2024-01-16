<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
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
                $templatePath = 'email.order.order_created';

                if (View::exists($templatePath)) {
                    $order = Order::find(1871);
                    $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

                    $template = View::make($templatePath, ['order' => $order])->render();
                    return response()->json(['template' => $template]);
                }
                break;
            case 'order-completed':
                $templatePath = 'email.order.order_completed';
                break;
                // Add more cases for other email templates as needed
            default:
                return response()->json(['error' => 'Template not found'], 404);
        }

        return response()->json(['error' => 'Template not found'], 404);
    }
}
