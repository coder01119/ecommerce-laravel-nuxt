<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShippingMethodPackingItemRequest;
use App\Http\Requests\UpdateShippingMethodPackingItemRequest;
use App\Models\ShippingMethod;
use App\Models\ShippingMethodPackingItem;
use Illuminate\Http\Request;

class ShippingMethodPackingItemController extends Controller
{
    public function index(ShippingMethod $shipping_method)
    {
        $packing_items = $shipping_method->packing_items;

        return response()->json($packing_items, 201);
    }

    public function show(ShippingMethod $shipping_method, ShippingMethodPackingItem $packing_item)
    {
        if (ShippingMethod::where('id', "=", $shipping_method->id)->exists()) {
            return response()->json($packing_item->load(['shipping_method']), 201);
        } else {
            return response()->json("This product attribute was not found", 400);
        }
    }

    public function store(StoreShippingMethodPackingItemRequest $request, ShippingMethod $shipping_method)
    {
        $validated = $request->validated();

        $packing_item = $shipping_method->packing_items()->create($validated);

        return response()->json($packing_item, 201);
    }

    public function update(UpdateShippingMethodPackingItemRequest $request, ShippingMethod $shipping_method, ShippingMethodPackingItem $packing_item)
    {
        $validated = $request->validated();

        $packing_item->fill($validated)->save();

        return response()->json($packing_item, 201);
    }

    public function destroy(ShippingMethod $shipping_method, ShippingMethodPackingItem $packing_item)
    {
        $packing_item->delete();

        return response()->json([
            "message" => "Packing Item is deleted"
        ], 201);
    }
}
