<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProductAttributeRequest;
use App\Http\Requests\AddProductImagesRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductImageRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Attribute;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Traits\ImageTrait;

class ProductController extends Controller
{
    use ImageTrait;

    public function index(){
        $products = Product::all();

        return response()->json($products, 201);
    }

    public function show(Product $product){
        return response()->json($product->load(["category", "parentProduct", "childrenProducts", "images", "attributes"]), 201);
    }

    public function store(StoreProductRequest $request){
        $validated = $request->validated();

        if($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Product::where('id', '=', $request->input("parent_id"))->exists()){
            $validated['parent_id'] = $request->input("parent_id");
        }else{ 
            $validated['parent_id'] = null;
        }

        $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");

        $product = Product::create($validated);

        if($request->hasFile("images")){
            foreach($request->images as $image_index => $image){
                $product->images()->save(new ProductImage([
                    "path" => $this->verifyAndUpload($request, "images." . $image_index, "images/products")
                ]));
            }
        }

        if(!empty($request->attributes_values)){
            foreach($request->attributes_values as $value){
                ProductAttribute::create([
                    'product_id' => $product->id,
                    'value_id' => $value,
                ]);
            }
        }

        return response()->json($product->load(["category", "parentProduct", "childrenProducts", "images", "attributes"]), 201);
    }

    public function update(UpdateProductRequest $request, Product $product){
        $validated = $request->validated();

        if($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Product::where('id', '=', $request->input("parent_id"))->exists() && $request->input("parent_id") != $product->id){
            $validated['parent_id'] = $request->input("parent_id");
        }else{ 
            $validated['parent_id'] = null;
        }

        if($request->hasFile('thumbnail')){
            $current_thumbnail = $product->getAttributes()["thumbnail"];

            $this->deleteFile($current_thumbnail);

            $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/products");
        }

        if($request->hasFile("images")){
            foreach($request->images as $image_index => $image){
                $product->images()->save(new ProductImage([
                    "path" => $this->verifyAndUpload($request, "images." . $image_index, "images/products")
                ]));
            }
        }

        if($request->exists('attributes_values')){
            foreach($request->attributes_values as $value_id){
                if(is_numeric($value_id) && !ProductAttribute::where('product_id', $product->id)->where('value_id', $value_id)->exists()){
                    ProductAttribute::create([
                        'product_id' => $product->id,
                        'value_id' => $value_id,
                    ]);
                }
            }
        }
        
        $product->fill($validated)->save();
        
        return response()->json($product->load(["category", "parentProduct", "childrenProducts", "images", "attributes"]), 201);
    }

    public function destroy(Product $product){
        $current_thumbnail = $product->getAttributes()["thumbnail"];

        $this->deleteFile($current_thumbnail);

        foreach($product->images as $product_image){
            $image_path = $product_image->getAttributes()["path"];

            $this->deleteFile($image_path);

            $product_image->delete();
        }

        $product->delete();

        return response()->json([
            "message" => "Product is deleted"
        ], 201);
    }

    // Methods for working with product
    public function indexAttribute(Product $product){
        return response()->json($product->attributes, 201);
    }

    public function addAttribute(AddProductAttributeRequest $request, Product $product){
        $validated = $request->validated();

        $validated['product_id'] = $product->id;

        ProductAttribute::create($validated);

        return response()->json([
            "message" => "Attribute has added"
        ], 201);
    }

    public function removeAttribute(Product $product, Attribute $attribute){
        $product->attributes()->detach($attribute->id);

        return response()->json([
            "message" => "Attribute has been detached"
        ], 201);
    }

    // Methods for working with product images
    public function indexImages(Product $product){
        return response()->json($product->images, 200);
    }

    public function addImages(AddProductImagesRequest $request, Product $product){
        if($request->hasFile("images")){
            foreach($request->images as $image_index => $image){
                $product->images()->save(new ProductImage([
                    "path" => $this->verifyAndUpload($request, "images." . $image_index, "images/products")
                ]));
            }
        }

        return response()->json($product->load(["images"]), 200);
    }

    public function removeImage(ProductImage $product_image){
        $image_path = $product_image->getAttributes()["path"];

        $this->deleteFile($image_path);

        $product_image->delete();

        return response()->json([
            "message" => "The image has been deleted"
        ], 201);
    }

    public function updateImage(UpdateProductImageRequest $request, ProductImage $product_image){
        $image_path = $product_image->getAttributes()["path"];

        $this->deleteFile($image_path);

        if($request->hasFile("image")){
            $product_image->fill([
                "path" => $this->verifyAndUpload($request, "image", "images/products")
            ])->save();
        }

        return response()->json($product_image, 201);
    }
}