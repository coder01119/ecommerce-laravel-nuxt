<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProductAttributeRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Http\Client\Request;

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

    public function addAttribute(AddProductAttributeRequest $request, Product $product){
        $validated = $request->validated();

        $validated['product_id'] = $product->id;

        ProductAttribute::create($validated);

        return response()->json([
            "message" => "Attribute has added"
        ], 201);
    }

    public function removeAttribute(AddProductAttributeRequest $request, Product $product){
        // Continue here
    }
}