<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(){
        return response()->json(Order::all(), 201);
    }

    public function show(Order $order){
        return response()->json($order->load(["billing_customer", "shipping_customer", "status"]), 201);
    }

    public function store(StoreOrderRequest $request){
        $validated = $request->validated();

        $validated['total'] = 0.0;

        $order = Order::create($validated);

        return response()->json($order, 201);
    }

    public function update(UpdateOrderRequest $request, Order $order){
        $order->fill($request->validated())->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status"]), 201);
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
}