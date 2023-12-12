<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductReserveItemRequest;
use App\Http\Requests\UpdateProductReserveItemRequest;
use App\Models\Product;
use App\Models\ProductReserveItem;
use Illuminate\Http\Request;

class ProductReserveItemController extends Controller
{
    public function index(Product $product)
    {
        $reserve_items = $product->reserveItems;

        return response()->json($reserve_items, 201);
    }

    public function show(Product $product, ProductReserveItem $reserve_item)
    {
        if (Product::where('id', "=", $product->id)->exists()) {
            return response()->json($reserve_item->load(['product']), 201);
        } else {
            return response()->json("This product attribute was not found", 400);
        }
    }

    public function store(StoreProductReserveItemRequest $request, Product $product)
    {
        $validated = $request->validated();

        $reserve_item = $product->reserveItems()->create($validated);

        return response()->json($reserve_item, 201);
    }

    public function update(UpdateProductReserveItemRequest $request, Product $product, ProductReserveItem $reserve_item)
    {
        $validated = $request->validated();

        $reserve_item->fill($validated)->save();

        return response()->json($reserve_item, 201);
    }

    public function destroy(Product $product, ProductReserveItem $reserve_item)
    {
        $reserve_item->delete();

        return response()->json([
            "message" => "Reserve Item is deleted"
        ], 201);
    }
}
