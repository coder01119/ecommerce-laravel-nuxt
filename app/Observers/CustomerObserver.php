<?php

namespace App\Observers;

use App\Integrations\WeFactIntegration;
use App\Models\Customer;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class CustomerObserver
{
    use WeFactTrait;

    /**
     * Handle the Customer "created" event.
     */
    public function created(Customer $customer): void
    {
        $this->syncDebtor($customer);
    }


    /**
     * Handle the Customer "updated" event.
     */
    public function updated(Customer $customer): void
    {
        $this->syncDebtor($customer);

        $woocommerce = resolve("woocommerce");

        if ($woocommerce->getEnabled()) {
            $billing_orders = $customer->billingOrders()->get();
            foreach ($billing_orders as $order) {
                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();

                    $billing_data = [
                        "first_name" => $customer->first_name,
                        "last_name" => $customer->last_name,
                        "email" => $customer->email,
                        "address_1" => $customer->address_1,
                        "address_2" => $customer->address_2,
                        "city" => $customer->city,
                        "state" => $customer->state,
                        "postcode" => $customer->zipcode,
                        "phone" => $customer->phone,
                    ];

                    $woocommerce_updated = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                        "billing" => $billing_data,
                    ), 'PUT');
                }
            }

            $shipping_orders = $customer->shippingOrders()->get();
            foreach ($shipping_orders as $order) {
                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();
                    $woocommerce = resolve("woocommerce");

                    $shipping_data = [
                        "first_name" => $customer->first_name,
                        "last_name" => $customer->last_name,
                        "email" => $customer->email,
                        "address_1" => $customer->address_1,
                        "address_2" => $customer->address_2,
                        "city" => $customer->city,
                        "state" => $customer->state,
                        "postcode" => $customer->zipcode,
                        "phone" => $customer->phone,
                    ];

                    $woocommerce_updated = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                        "shipping" => $shipping_data,
                    ), 'PUT');
                }
            }
        }
    }

    /**
     * Handle the Customer "deleting" event.
     */
    public function deleting(Customer $customer): void
    {
        try {
            $wefactIntegration = new WeFactIntegration();
            $wefactIntegration->deleteDebtor($customer);
            Log::info("WeFactTrait-Debtor deleted" . $customer->id);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-SyncDebtor Error: " . $th->getMessage());
        }

        $woocommerce = resolve("woocommerce");

        if ($woocommerce->getEnabled()) {
            $billing_orders = $customer->billingOrders()->get();
            foreach ($billing_orders as $order) {
                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();
                    $woocommerce = resolve("woocommerce");

                    $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                        'force' => true
                    ), 'DELETE');
                    $woocommerce_order->delete();
                }
            }

            $shipping_orders = $customer->shippingOrders()->get();
            foreach ($shipping_orders as $order) {
                if ($order->woocommerceOrder()->exists()) {
                    $woocommerce_order = $order->woocommerceOrder()->first();
                    $woocommerce = resolve("woocommerce");

                    $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(
                        'force' => true
                    ), 'DELETE');
                }
            }
        }
    }
}
