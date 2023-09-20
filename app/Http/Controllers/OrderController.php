<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\OrderStatus;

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

        return response()->json($order->load(["billing_customer", "shipping_customer", "status"]), 201);
    }

    public function update(UpdateOrderRequest $request, Order $order){
        $order->fill($request->validated())->save();

        return response()->json($order->load(["billing_customer", "shipping_customer", "status"]), 201);
    }

    public function destroy(Order $order){

        if(empty($order->status) || $order->status->slug != "trash"){
            $status_id = OrderStatus::firstWhere("slug", "trash")->id;

            $order->fill([
                "status_id" => $status_id,
                "prev_status_id" => $order->status_id
            ])->save();

            return response()->json([
                "message" => "The order was moved to trash"
            ], 201);
        }

        $order->delete();

        return response()->json([
            "message" => "Order is deleted"
        ], 201);
    }

    public function restore(Order $order){
        $order->fill([
            "status_id" => $order->prev_status_id,
            "prev_status_id" => null
        ])->save();

        return response()->json([
            "message" => "Order is restored"
        ], 201);
    }
}