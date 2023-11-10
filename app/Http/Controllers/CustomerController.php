<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(){
        $customers = Customer::all();
        return response()->json($customers, 200);
    }

    public function show(Customer $customer){

        return response()->json($customer, 200);
    }

    public function store(StoreCustomerRequest $request){
        $validated = $request->validated();

        $customer = Customer::firstOrCreate([
            "email" => $validated['email'],
            "phone" => $validated['phone']
        ], $request->except(['email', 'phone']));

        return response()->json($customer, 201);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer){
        $customer->fill($request->all())->save();

        $billing_orders = $customer->billingOrders()->get();
        foreach($billing_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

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
        foreach($shipping_orders as $order){
            if($order->woocommerceOrder()->exists()){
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

        return response()->json($customer, 201);
    }

    public function destroy(Customer $customer){
        $billing_orders = $customer->billingOrders()->get();
        foreach($billing_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $woocommerce_deleted = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(), 'DELETE');
                
                $woocommerce_order->delete();
            }
        }

        $shipping_orders = $customer->shippingOrders()->get();
        foreach($shipping_orders as $order){
            if($order->woocommerceOrder()->exists()){
                $woocommerce_order = $order->woocommerceOrder()->first();
                $woocommerce = resolve("woocommerce");

                $woocommerce_deleted = $woocommerce->sendRequest("orders/" . $woocommerce_order->woocommerce_order_id, array(), 'DELETE');
            
                $woocommerce_order->delete();
            }
        }

        $customer->delete();

        return response()->json([
            "message" => "Customer is deleted"
        ], 201);
    }
}