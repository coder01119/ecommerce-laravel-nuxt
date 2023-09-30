<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductPriceRequest;
use App\Http\Requests\UpdateProductPriceRequest;
use App\Models\Product;
use App\Models\ProductPrice;

class ProductPriceController extends Controller
{
    public function index(Product $product){
        return response()->json($product->load(["prices"]), 200);
    }

    public function store(StoreProductPriceRequest $request, Product $product){
        $validated = $request->validated();

        if(ProductPrice::where("product_id", $product->id)->where("min_count", $validated['min_count'])->exists()){
            return response()->json([
                "message" => "This min count is already used"
            ], 200);
        }

        $product->prices()->save(new ProductPrice($validated));

        return response()->json($product->load(["prices"]), 200);
    }

    public function update(UpdateProductPriceRequest $request, Product $product, ProductPrice $product_price){
        $validated = $request->validated();

        if(!empty($request->get("min_count")) && $request->get("min_count") != $product_price->min_count && ProductPrice::where("product_id", $product->id)->where("min_count", $validated['min_count'])->exists()){
            return response()->json([
                "message" => "This min count is already used"
            ], 200);
        }

        $product_price->fill($validated)->save();

        return response()->json($product->load(["prices"]), 200);
    }

    public function destroy(Product $product, ProductPrice $product_price){
        $product_price->delete();

        return response()->json($product->load("prices"), 200);
    }
}