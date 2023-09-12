<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();

        return response()->json($categories, 200);
    }

    public function show(Category $category){
        return response()->json($category, 200);
    }

    public function store(StoreCategoryRequest $request){
        $validated = $request->validated();

        if($request->file('thumbnail')){
            $thumbnail = $request->file('thumbnail');
            $thumbnail_path = public_path("images/categories");
            $thumbnail_name = $validated['slug'].'.'.$thumbnail->extension();

            $thumbnail->move($thumbnail_path, $thumbnail_name);

            $validated['thumbnail'] = $thumbnail_path . "/" . $thumbnail_name;
        }

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
    
    public function update(UpdateCategoryRequest $request, Category $category){
        $validated = $request->validated();

        if($request->file('thumbnail')){
            if(file_exists($category->thumbnail)){
                unlink($category->thumbnail);
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnail_path = public_path("images/categories");
            $thumbnail_name = $request->input("slug", $category->slug).'.'.$thumbnail->extension();

            $thumbnail->move($thumbnail_path, $thumbnail_name);

            $validated['thumbnail'] = $thumbnail_path . "/" . $thumbnail_name;
        }

        $category->fill($validated)->save();

        return response()->json($category, 201);
    }

    public function destroy(Category $category){
        if(file_exists($category->thumbnail)){
            unlink($category->thumbnail);
        }

        $category->delete();

        return response()->json([
            "message" => "Category is deleted"
        ], 201);
    }
    
    // Create function for getting all category products
}