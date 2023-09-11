<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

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
            $thumbnail = $request->file('thumbanil');
            $thumbnail_path = public_path("images/categories");
            $thumbnail_name = $validated->slug.'.'.$thumbnail->extension();

            $thumbnail->move($thumbnail_path, $thumbnail_name);

            $validated->thumbnail = $thumbnail_path . $thumbnail_name;
        }

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
}