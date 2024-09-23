<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Traits\ImageTrait;

class CategoryController extends Controller
{
    use ImageTrait;

    public function index(){
        $categories = Category::all();

        return response()->json($categories, 200);
    }

    public function show(Category $category){
        return response()->json($category, 200);
    }

    public function store(StoreCategoryRequest $request){
        $validated = $request->validated();

        if($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Category::where('id', '=', $request->input("parent_id"))->exists()){
            $validated['parent_id'] = $request->input("parent_id");
        }else{ 
            $validated['parent_id'] = null;
        }

        $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/categories");

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
    
    public function update(UpdateCategoryRequest $request, Category $category){
        $validated = $request->validated();

        if($request->hasFile('thumbnail')){
            $current_thumbnail = $category->getAttributes()["thumbnail"];

            $this->deleteFile($current_thumbnail);

            $validated['thumbnail'] = $this->verifyAndUpload($request, 'thumbnail', "images/categories");
        }

        if($request->exists("parent_id") && is_numeric($request->input("parent_id")) && Category::where('id', '=', $request->input("parent_id"))->exists()){
            $validated['parent_id'] = $request->input("parent_id");
        }else{ 
            $validated['parent_id'] = null;
        }

        $category->fill($validated)->save();

        return response()->json($category, 201);
    }

    public function destroy(Category $category){
        $current_thumbnail = $category->getAttributes()["thumbnail"];

        $this->deleteFile($current_thumbnail);

        $category->delete();

        return response()->json([
            "message" => "Category is deleted"
        ], 201);
    }
    
    public function showProducts(Category $category){
        $products = $category->products;
        $bundles = $category->bundles;

        return response()->json([
            "products" => $products, 
            "bundles" => $bundles
        ], 201);
    }
}