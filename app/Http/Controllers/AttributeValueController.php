<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttributeValueRequest;
use App\Http\Requests\UpdateAttributeValueRequest;
use App\Models\Attribute;
use App\Models\AttributeValue;

class AttributeValueController extends Controller
{
    public function index(Attribute $attribute){
        $attribute_values = $attribute->values;

        return response()->json($attribute_values, 201);
    }

    public function show(Attribute $attribute, AttributeValue $attribute_value){
        if(Attribute::where('id', "=", $attribute->id)->exists()){
            return response()->json($attribute_value->load(['attribute']), 201);
        }else{
            return response()->json("This product attribute was not found", 400);
        }
    }

    public function store(StoreAttributeValueRequest $request, Attribute $attribute){
        $validated = $request->validated();

        $attribute_value = $attribute->values()->create($validated);

        return response()->json($attribute_value, 201);
    }

    public function update(UpdateAttributeValueRequest $request, Attribute $attribute, AttributeValue $attribute_value){
        $validated = $request->validated();

        $attribute_value->fill($validated)->save();

        return response()->json($attribute_value, 201);
    }

    public function destroy(Attribute $attribute, AttributeValue $attribute_value){
        $attribute_value->delete();

        return response()->json([
            "message" => "Product attribute`s value is deleted"
        ], 201);
    }
}