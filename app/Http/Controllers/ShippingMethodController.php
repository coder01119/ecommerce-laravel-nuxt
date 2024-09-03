<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateShippingCostRequest;
use App\Http\Requests\StoreShippingMethodRequest;
use App\Http\Requests\UpdateShippingMethodRequest;
use App\Models\ShippingMethod;
use App\Traits\ShippingCalculationTrait;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    use ShippingCalculationTrait;

    public function index()
    {
        return response()->json(ShippingMethod::all(), 201);
    }

    public function show(ShippingMethod $shipping_method)
    {
        return response()->json($shipping_method, 201);
    }

    public function store(StoreShippingMethodRequest $request)
    {
        $shipping_method = ShippingMethod::create($request->validated());

        return response()->json($shipping_method, 201);
    }

    public function update(UpdateShippingMethodRequest $request, ShippingMethod $shipping_method)
    {
        $shipping_method->fill($request->validated())->save();

        return response()->json($shipping_method, 201);
    }

    public function calculateShippingCost(CalculateShippingCostRequest $request, ShippingMethod $shipping_method)
    {
        $shipping_cost_str = $shipping_method->cost;

        $address = (!empty($request['address'])) ? $request['address'] : "";

        $total = $this->costCalculation($shipping_cost_str, collect($request['cart_items']), $address, $request['cart_total']);

        return response()->json($total, 200);
    }

    public function destroy(ShippingMethod $shipping_method)
    {
        $shipping_method->delete();

        return response()->json([
            "message" => "The shipping method is deleted"
        ], 201);
    }
}