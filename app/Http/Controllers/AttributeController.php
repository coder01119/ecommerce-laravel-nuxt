<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttributeRequest;
use App\Http\Requests\UpdateAttributeRequest;
use App\Models\Attribute;

class AttributeController extends Controller
{
    public function index(){
        $attributres = Attribute::all();

        return response()->json($attributres, 201);
    }

    public function show(Attribute $attribute){
        return response()->json($attribute->load(['values']), 201);
    }

    public function store(StoreAttributeRequest $request){
        $validated = $request->validated();

        $attribute = Attribute::firstOrCreate([
            "slug" => $validated['slug'],
        ], $request->except(['slug']));

        return response()->json($attribute, 201);
    }

    public function update(UpdateAttributeRequest $request, Attribute $attribute){
        $validated = $request->validated();

        $attribute->fill($validated)->save();

        return response()->json($attribute, 201);
    }

    public function destroy(Attribute $attribute){
        $attribute->delete();

        return response()->json([
            "message" => "Product attribute is deleted"
        ], 201);
    }
}