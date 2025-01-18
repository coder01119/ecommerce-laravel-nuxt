<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderStatusRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderStatus;

class StatusController extends Controller
{
    public function index()
    {
        return response()->json(OrderStatus::all(), 200);
    }

    public function show(OrderStatus $order_status)
    {
        return response()->json($order_status->load("orders"), 200);
    }

    public function store(StoreOrderStatusRequest $request)
    {
        $validated = $request->validated();

        $order_status = OrderStatus::create($validated);

        return response()->json($order_status, 201);
    }

    public function update(UpdateOrderStatusRequest $request, OrderStatus $order_status)
    {
        $order_status->fill($request->validated())->save();

        return response()->json($order_status, 201);
    }

    public function destroy(OrderStatus $order_status)
    {
        $order_status->delete();

        return response()->json([
            "message" => "Order status is deleted"
        ], 201);
    }
}