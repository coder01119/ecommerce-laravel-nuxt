<?php

namespace App\Integrations;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SjoeffIntegration
{
    private $clientId;
    private $clientSecret;
    private $accessToken;
    private $url = 'https://www.sjoeff.nl/api/';

    public function __construct()
    {
        $this->clientId = env('SJOEFF_CLIENT_ID');
        $this->clientSecret = env('SJOEFF_CLIENT_SECRET');
        $this->auth();
    }

    public function auth()
    {
        $response = Http::post($this->url . "auth/token", [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'client_credentials',
        ]);

        if ($response->successful()) {
            $this->accessToken = $response->json('access_token');
            Log::info("Sjoeff access token: " . $this->accessToken);
        } else {
            // handle authentication error
        }
    }

    public function sendPackage(Order $order)
    {
        Log::info("Sending package to Sjoeff" . json_encode($order));

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
        ])->post($this->url . "package", [
            'order_number' => $order->order_number,
            'recipient' => [
                'phone_number' => $order->billingCustomer->phone_number,
                'email' => $order->billingCustomer->email,
                'name' =>  $order->billingCustomer->first_name . ' ' . $order->billingCustomer->last_name,
                'company_name' => 'quam',
                'address' => [
                    'address' => $order->billingCustomer->address_1,
                    'country' => "NL",
                    'city' => $order->billingCustomer->city,
                    'house_number' => $order->billingCustomer->address_2,
                    'postal_code' => $order->billingCustomer->zipcode,
                    'country_state' => $order->billingCustomer->state,
                ],
            ],
            'items' => [
                [
                    'name' => 'pariatur',
                    'sku' => 'adipisci',
                    'quantity' => 1,
                    'weight' => 20,
                    'height' => 20,
                    'length' => 20,
                    'width' => 20,
                    'type' => 'package',
                    'value' => 58.278977,
                ],
            ],
        ]);

        if ($response->successful()) {
            Log::info("Package submitted successfully");
            // handle successful package submission
        } else {
            Log::info("Package submission failed");
            $statusCode = $response->status();
            $errorMessage = $response->json('message');
            // handle package submission error

            // You can log or do whatever you need with the error message and status code
            Log::error("Package submission failed with status code: " . $statusCode);
            Log::error("Error message: " . $errorMessage);
        }
    }
}
