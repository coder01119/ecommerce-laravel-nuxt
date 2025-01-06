<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProductAttributeRequest;
use App\Http\Requests\AddProductImageRequest;
use App\Http\Requests\SetChildrenProductRequest;
use App\Http\Requests\SetUpsellProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductImageRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use App\Traits\ImageTrait;
use App\Traits\InventoryTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ImageTrait, InventoryTrait;

    public function index(Request $request)
    {
        $products = Product::where($request->except([
            'only_child',
        ]));

        if ($request->exists('only_child') && $request->input('only_child')) {
            $products = $products->doesntHave("childrenProducts");
        }

        $products = $products->get();

        return response()->json($products, 201);
    }

    public function show(Product $product)
    {
        $attributes = collect();

        foreach ($product->attributeValues as $attribute_value) {
            $attributes->push(AttributeValue::find($attribute_value->id)->attribute()->first());
        }

        $product->setAttribute("attributes", $attributes->unique()->values());

        return response()->json($product->load([
            "category",
            "parentProducts",
            "childrenProducts",
            "images",
            "attributeValues",
            "packingItems"
        ]), 201);
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        if ($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Product::where('id', '=', $request->input("parent_id"))->exists()) {
            $validated['parent_id'] = $request->input("parent_id");
        } else {
            $validated['parent_id'] = null;
        }

        $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");

        if(empty($validated['packing_name']) || $validated['packing_name'] != "" || $validated['packing_name'] != "null"){
            $validated['packing_name'] = $validated['name'];
        }

        $product = Product::create($validated);

        return response()->json($product->load([
            "category",
            "parentProducts",
            "childrenProducts",
            "images",
            "attributeValues",
            "packingItems"
        ]), 201);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        if ($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Product::where('id', '=', $request->input("parent_id"))->exists() && $request->input("parent_id") != $product->id) {
            $validated['parent_id'] = $request->input("parent_id");
        } else {
            $validated['parent_id'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $current_thumbnail = $product->getAttributes()["thumbnail"];

            $this->deleteFile($current_thumbnail);

            $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");
        }

        if(empty($validated['packing_name']) || $validated['packing_name'] != "" || $validated['packing_name'] != "null"){
            $validated['packing_name'] = $validated['name'];
        }

        $product->fill($validated)->save();

        return response()->json($product->load([
            "category",
            "parentProducts",
            "childrenProducts",
            "images",
            "attributeValues",
            "packingItems"
        ]), 201);
    }

    public function destroy(Product $product)
    {
        $current_thumbnail = $product->getAttributes()["thumbnail"];

        $this->deleteFile($current_thumbnail);

        foreach ($product->images as $product_image) {
            $image_path = $product_image->getAttributes()["path"];

            $this->deleteFile($image_path);

            $product_image->delete();
        }

        $product->delete();

        return response()->json([
            "message" => "Product is deleted"
        ], 201);
    }

    // Methods for working with attribute value
    public function indexAttributeValues(Product $product)
    {
        return response()->json($product->attributeValues()->get(), 201);
    }

    public function addAttributeValue(AddProductAttributeRequest $request, Product $product)
    {
        $validated = $request->validated();

        if (ProductAttributeValue::where('product_id', $product->id)->where("value_id", $validated['value_id'])->exists()) {
            return response()->json([
                "message" => "This value has been already added"
            ], 409);
        }

        $validated['product_id'] = $product->id;

        ProductAttributeValue::create($validated);

        $attributes = collect();

        foreach ($product->attributeValues()->get() as $attribute_value) {
            $attributes->push(AttributeValue::find($attribute_value->id)->attribute()->first());
        }

        $product->setAttribute("attributes", $attributes->unique()->values());

        return response()->json($product->load([
            "category",
            "parentProducts",
            "childrenProducts",
            "images",
            "attributeValues",
            "packingItems"
        ]), 201);
    }

    public function removeAttributeValue(Product $product, AttributeValue $attribute_value)
    {
        $product->attributeValues()->detach($attribute_value->id);

        return response()->json($product->load(["attributeValues"]), 201);
    }

    // Methods for working with product images
    public function indexImages(Product $product)
    {
        return response()->json($product->images, 200);
    }

    public function addImage(AddProductImageRequest $request, Product $product)
    {
        if ($request->hasFile("image")) {
            $product->images()->save(new ProductImage([
                "path" => $this->verifyAndUpload($request, "image", "images/products")
            ]));
        }

        return response()->json($product->load([
            "category",
            "parentProducts",
            "childrenProducts",
            "images",
            "attributeValues",
            "packingItems"
        ]), 201);
    }

    public function removeImage(Product $product, ProductImage $product_image)
    {
        if ($product_image->product_id != $product->id) {
            return response()->json([
                "message" => "The image is not found"
            ], 404);
        }

        $image_path = $product_image->getAttributes()["path"];

        $this->deleteFile($image_path);

        $product_image->delete();

        return response()->json($product->load(["images"]), 201);
    }

    public function updateImage(UpdateProductImageRequest $request, Product $product, ProductImage $product_image)
    {
        if ($product_image->product_id != $product->id) {
            return response()->json([
                "message" => "The image is not found"
            ], 404);
        }

        $image_path = $product_image->getAttributes()["path"];

        $this->deleteFile($image_path);

        if ($request->hasFile("image")) {
            $product_image->fill([
                "path" => $this->verifyAndUpload($request, "image", "images/products")
            ])->save();
        }

        return response()->json($product->load(["images"]), 201);
    }

    // Methods for Stock Managment
    public function indexMonthStock(Request $request, Product $product)
    {
        $orders = $this->getProductMonthStock($product, $request->get("month"), $request->get("year"));

        return response()->json($orders, 200);
    }

    public function checkProductAvailability(Request $request, Product $product)
    {
        if ($product->stock == -1)
            return response()->json(true, 200);

        $months = [];

        $start_date = Carbon::createFromFormat('Y-m-d', $request->get("start_date"))->startOfDay();
        $end_date = Carbon::createFromFormat('Y-m-d', $request->get("end_date"))->startOfDay();

        for ($date = Carbon::createFromFormat('Y-m-d', $request->get("start_date"))->startOfMonth(); $date <= Carbon::createFromFormat('Y-m-d', $request->get("end_date"))->startOfMonth(); $date->addMonth()) {
            $months[$date->format("m")] = $this->getProductMonthStock($product, $date->format("m"), $date->format("Y"));
        }

        $is_available = true;
        for ($date = clone $start_date; $date <= $end_date; $date->addDay()) {
            if ($months[$date->format("m")][$date->format("j")] < intval($request->get("quantity"))) {
                $is_available = false;
                break;
            }
        }

        return response()->json($is_available, 200);
    }

    // Methods for Upsells
    public function getUpsellProducts(Product $product)
    {
        return response()->json($product->upsells()->get(), 200);
    }

    public function addUpsellProduct(SetUpsellProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->upsells()->attach([
            'upsell_id' => $validated['upsell_id']
        ]);

        return response()->json($product->upsells()->get(), 200);
    }

    public function destroyUpsellProduct(Product $product, Product $upsell)
    {
        $product->upsells()->detach([
            'upsell_id' => $upsell->id
        ]);

        return response()->json($product->upsells()->get(), 200);
    }

    // Methods for Children
    public function getChildrenProducts(Product $product)
    {
        return response()->json($product->childrenProducts()->get(), 200);
    }

    public function addChildrenProduct(SetChildrenProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->childrenProducts()->attach([
            'children_id' => $validated['children_id']
        ]);

        return response()->json($product->childrenProducts()->get(), 200);
    }

    public function destroyChildrenProduct(Product $product, Product $children)
    {
        $product->childrenProducts()->detach([
            'children_id' => $children->id
        ]);

        return response()->json($product->childrenProducts()->get(), 200);
    }
}