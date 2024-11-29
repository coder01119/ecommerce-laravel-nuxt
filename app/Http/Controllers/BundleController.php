<?php

namespace App\Http\Controllers;

use App\Http\Requests\SetBundleProductRequest;
use App\Http\Requests\SetUpsellBundleRequest;
use App\Http\Requests\StoreBundleRequest;
use App\Http\Requests\UpdateBundleRequest;
use App\Models\Bundle;
use App\Models\Product;
use App\Traits\ImageTrait;
use App\Traits\InventoryTrait;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    use ImageTrait, InventoryTrait;

    public function index()
    {
        $bundles = Bundle::all();

        return response()->json($bundles, 201);
    }

    public function show(Bundle $bundle)
    {
        return response()->json($bundle, 201);
    }

    public function store(StoreBundleRequest $request)
    {
        $validated = $request->validated();

        $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");

        $bundle = Bundle::create($validated);

        return response()->json($bundle, 201);
    }

    public function update(UpdateBundleRequest $request, Bundle $bundle)
    {
        $validated = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $current_thumbnail = $bundle->getAttributes()["thumbnail"];

            $this->deleteFile($current_thumbnail);

            $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");
        }

        $bundle->fill($validated)->save();

        return response()->json($bundle->load([
            "products",
        ]), 201);
    }

    public function destroy(Bundle $bundle)
    {
        $current_thumbnail = $bundle->getAttributes()["thumbnail"];

        $this->deleteFile($current_thumbnail);

        $bundle->delete();

        return response()->json([
            "message" => "Product is deleted"
        ], 201);
    }

    // Methods for Bundle`s products
    public function getBundleProducts(Bundle $bundle)
    {
        return response()->json($bundle->products()->get(), 200);
    }

    public function addBundleProduct(SetBundleProductRequest $request, Bundle $bundle)
    {
        $validated = $request->validated();

        $bundle->products()->attach($validated['product_id'], [
            "quantity" => $validated['quantity']
        ]);

        return response()->json($bundle->products()->get(), 200);
    }

    public function destroyBundleProduct(Bundle $bundle, Product $product)
    {
        $bundle->products()->detach([
            'product_id' => $product->id
        ]);

        return response()->json($bundle->products()->get(), 200);
    }

    // Methods for Upsells
    public function getUpsellProducts(Product $product)
    {
        return response()->json($product->upsells()->get(), 200);
    }

    public function addUpsellProduct(SetUpsellBundleRequest $request, Bundle $bundle)
    {
        $validated = $request->validated();

        $bundle->upsells()->attach([
            'upsell_id' => $validated['upsell_id']
        ]);

        return response()->json($bundle->upsells()->get(), 200);
    }

    public function destroyUpsellProduct(Bundle $bundle, Product $upsell)
    {
        $bundle->upsells()->detach([
            'upsell_id' => $upsell->id
        ]);

        return response()->json($bundle->upsells()->get(), 200);
    }
}