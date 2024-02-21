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
        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);
        Log::info("Sending package to Sjoeff" . json_encode($order));

        if (isset($order->shippingMethod->data)) {
            $order->shippingMethod->data = json_decode($order->shippingMethod->data);
        }

        $items = [];
        // Loop through the $order items and add them to the $packageData items array
        foreach ($order->items as $item) {
            $items[] = [
                'name' => $item['product']['name'],
                'sku' => '', // Add the appropriate SKU if available
                'quantity' => $item['quantity'],
                'weight' => $item['product']['weight'] ?? 20,
                'height' => $item['product']['height'] ?? 20,
                'length' => $item['product']['length'] ?? 20,
                'width' => $item['product']['width'] ?? 20,
                'type' => 'package',
                'value' => $item['total'],
            ];
        }

        $pickupPoint = [];
        if ($order->shippingMethod->data && $order->shippingMethod->data->sjoeff_pickup_point) {
            $pickupPoint = [
                'distributor_code' => $order->shippingMethod->data->sjoeff_pickup_point->distributor_code,
                'identifier' => $order->shippingMethod->data->sjoeff_pickup_point->identifier,
                'name' => $order->shippingMethod->data->sjoeff_pickup_point->name,
                'address' => [
                    'country' => "NL",
                    'city' => $order->shippingMethod->data->sjoeff_pickup_point->city,
                    'house_number' => $order->shippingMethod->data->sjoeff_pickup_point->house_number,
                    'postal_code' => $order->shippingMethod->data->sjoeff_pickup_point->postal_code,
                    'address' => $order->shippingMethod->data->sjoeff_pickup_point->address,
                ],
            ];
        }

        $packageData = [
            'order_number' => $order->order_number,
            'recipient' => [
                'phone_number' => $order->billingCustomer->phone,
                'email' => $order->billingCustomer->email,
                'name' =>  $order->billingCustomer->first_name . ' ' . $order->billingCustomer->last_name,
                'company_name' => $order->billingCustomer->company,
                'address' => [
                    'address' => $order->billingCustomer->address_1,
                    'country' => "NL",
                    'city' => $order->billingCustomer->city,
                    'house_number' => $order->billingCustomer->address_2,
                    'postal_code' => $order->billingCustomer->zipcode,
                    'country_state' => $order->billingCustomer->state,
                ],
            ],
            'items' => $items,
            'pickup_point' => $pickupPoint,
            'packing_method' => "none",
        ];

        // 'service_code' => $order->shippingMethod->method->service_code ?? "",
        if ($order->shippingMethod->method->service_code) {
            $packageData['service_code'] = $order->shippingMethod->method->service_code;
        }

        $packageRData = [
            'order_number' => $order->order_number . "R",
            'recipient' => [
                'phone_number' => "085-0600996",
                'email' => "pakketten@huurbijdaniek.nl",
                'name' =>  "Daniek de Groot",
                'company_name' => 'Huurbijdaniek.nl',
                'address' => [
                    'address' => "A de Graaflaan",
                    'country' => "NL",
                    'city' => "Woubrugge",
                    'house_number' => "5-7870",
                    'postal_code' => "2481KL",
                ],
            ],
            'items' => $items,
            'packing_method' => "none"
        ];


        Log::info("Package data: " . json_encode($packageData));
        Log::info("Package R data: " . json_encode($packageRData));

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
        ])->post($this->url . "package", $packageData);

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

        $rResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
        ])->post($this->url . "package", $packageRData);

        if ($rResponse->successful()) {
            Log::info("Package R submitted successfully");
            // handle successful package submission
        } else {
            Log::info("Package submission failed");
            $statusCode = $rResponse->status();
            $errorMessage = $rResponse->json('message');
            // handle package submission error

            // You can log or do whatever you need with the error message and status code
            Log::error("Package R submission failed with status code: " . $statusCode);
            Log::error("Error R message: " . $errorMessage);
        }
    }
}
