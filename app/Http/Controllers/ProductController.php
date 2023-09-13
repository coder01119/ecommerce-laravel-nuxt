<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();

        return response()->json($products, 201);
    }

    public function show(Product $product){
        return response()->json($product->load(["category", "parentProduct", "childrenProducts"]), 201);
    }

    public function store(StoreProductRequest $request){
        $product = Product::create($request->validated());

        return response()->json($product, 201);
    }

    public function update(UpdateProductRequest $request, Product $product){
        $product->fill($request->validated())->save();
        
        return response()->json($product, 201);
    }

    public function destroy(Product $product){
        $product->delete();

        return response()->json([
            "message" => "Product is deleted"
        ], 201);
    }
}