<?php

namespace App\Http\Controllers;

use App\Http\Requests\SetOrderShippingMethodRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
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

    public function setShippingMethod(SetOrderShippingMethodRequest $request, Order $order){
        $validated = $request->validated();

        $shipping_method = ShippingMethod::find($validated['shipping_method_id']);
        $shipping_cost_str = $shipping_method->cost;

        $validated['total'] = $this->costCalculation($shipping_cost_str, $order->shipping_customer->full_address);
        $validated["tax_total"] = $validated['total'] * 0.21;

        $order->total += $validated['total'] - ((!empty($order->shipping_method)) ? $order->shipping_method->total : 0);

        $order->shipping_method()->updateOrCreate(
            [
                "order_id" => $order->id
            ],
            $validated
        );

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