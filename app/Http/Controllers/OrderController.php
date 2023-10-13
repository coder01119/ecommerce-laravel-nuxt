<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddOrderShippingMethodRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UpdateOrderShippingMethodRequest;
use App\Models\Order;
use App\Models\OrderShipping;
use App\Models\ShippingMethod;
use App\Traits\ShippingCalculationTrait;

class OrderController extends Controller
{
    use ShippingCalculationTrait;

    public function index(){
        return response()->json(Order::all(), 201);
    }

    public function show(Order $order){
        return response()->json($order->load(["billing_customer", "shipping_customer", "status", "shipping_method", "items"]), 201);
    }

    public function store(StoreOrderRequest $request){
        $validated = $request->validated();

        $validated['total'] = 0.0;

        $order = Order::create($validated);

        return response()->json($order, 201);
    }

    public function update(UpdateOrderRequest $request, Order $order){
        $order->fill($request->validated())->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status", "shipping_method", "items"]), 201);
    }

    public function destroy(Order $order){

        if($order->trashed()){
            $order->forceDelete();

            return response()->json([
                "message" => "Order is deleted"
            ], 201);
        }

        $order->delete();

        return response()->json([
            "message" => "Order has added to trash"
        ], 201);
    }

    public function restore(Order $order){
        $order->restore();

        return response()->json([
            "message" => "Order is restored"
        ], 201);
    }

    public function indexShippingMethod(Order $order){
        return response()->json($order->shipping_method, 201);
    }

    public function addShippingMethod(AddOrderShippingMethodRequest $request, Order $order){
        $validated = $request->validated();

        $shipping_method = ShippingMethod::find($validated['shipping_method_id']);
        $shipping_cost_str = $shipping_method->cost;

        $validated['total'] = $this->costCalculation($shipping_cost_str, $order->shipping_customer->full_address);

        $validated["tax_total"] = $validated['total'] * 0.21;

        $order_shipping_method = new OrderShipping($validated);

        $order->shipping_method()->save($order_shipping_method);

        $order->total += $validated['total'];
        $order->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status", "shipping_method", "items"]), 201);
    }

    public function updateShippingMethod(UpdateOrderShippingMethodRequest $request, Order $order){ 
        $order_shipping_method = $order->shipping_method()->first();

        if(!$order_shipping_method){
            return response()->json([
                "message" => "This order does not have a shipping method"
            ], 201);
        }

        $validated = $request->validated();

        $shipping_method = ShippingMethod::find(!empty($validated['shipping_method_id'])?$validated['shipping_method_id']:$order_shipping_method->shipping_method_id);
        $shipping_cost_str = $shipping_method->cost;

        $validated['total'] = $this->costCalculation($shipping_cost_str, $order->shipping_customer->full_address);

        $validated["tax_total"] = $validated['total'] * 0.21;
        $order->total += $validated['total'] - $shipping_method->total;

        $order_shipping_method->fill($validated)->save();

        $order->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status", "shipping_method", "items"]), 201);
    }

    public function destroyShippingMethod(Order $order){ 
        $shipping_method = $order->shipping_method()->first();

        if(!$shipping_method){
            return response()->json([
                "message" => "This order does not have a shipping method"
            ], 201);
        }
        $order->total -= $shipping_method->total;

        $shipping_method->delete();

        $order->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status", "shipping_method", "items"]), 201);
    }
}