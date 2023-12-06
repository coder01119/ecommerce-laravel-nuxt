<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductPackingItemRequest;
use App\Http\Requests\UpdateProductPackingItemRequest;
use App\Models\Product;
use App\Models\ProductPackingItem;
use Illuminate\Http\Request;

class ProductPackingItemController extends Controller
{
    public function index(Product $product)
    {
        $packing_items = $product->packingItems;

        return response()->json($packing_items, 201);
    }

    public function show(Product $product, ProductPackingItem $packing_item)
    {
        if (Product::where('id', "=", $product->id)->exists()) {
            return response()->json($packing_item->load(['product']), 201);
        } else {
            return response()->json("This product attribute was not found", 400);
        }
    }

    public function store(StoreProductPackingItemRequest $request, Product $product)
    {
        $validated = $request->validated();

        $packing_item = $product->packing_items()->create($validated);

        return response()->json($packing_item, 201);
    }

    public function update(UpdateProductPackingItemRequest $request, Product $product, ProductPackingItem $packing_item)
    {
        $validated = $request->validated();

        $packing_item->fill($validated)->save();

        return response()->json($packing_item, 201);
    }

    public function destroy(Product $product, ProductPackingItem $packing_item)
    {
        $packing_item->delete();

        return response()->json([
            "message" => "Packing Item is deleted"
        ], 201);
    }
}
