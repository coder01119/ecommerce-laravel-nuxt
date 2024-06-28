<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteProductRequest;
use App\Http\Requests\UpdateQuoteProductRequest;
use App\Models\Quote;
use App\Models\QuoteProductItem;
use Illuminate\Http\Request;

class QuoteProductController extends Controller
{
    public function store(Quote $quote, StoreQuoteProductRequest $request)
    {
        $validated = $request->validated();

        // Create quote product items
        foreach ($validated['products'] as $product) {
            $quote_item = $quote->products()->create([
                'quote_id' => $quote->id,
                'parent_id' => null,
                'product_id' => $product['product_id'],
                'quantity' => $product['quantity'],
            ]);

            if(!empty($product['children']) && is_array($product['children'])){
                foreach ($product['children'] as $child) {
                    $quote_item->children()->create([
                        'quote_id' => $quote->id,
                        'parent_id' => $quote_item->id,
                        'product_id' => $child['product_id'],
                        'quantity' => $child['quantity'],
                    ]);
                }
            }
        }

        return response()->json($quote->load(["products"]), 201);
    }

    public function update(Quote $quote, QuoteProductItem $quote_product_item, UpdateQuoteProductRequest $request)
    {
        $validated = $request->validated();

        $quote_product_item->fill($validated)->save();

        return response()->json($quote->load(["products"]), 201);
    }

    public function destroy(Quote $quote, QuoteProductItem $quote_product_item)
    {
        $quote_product_item->delete();

        return response()->json($quote->load(["products"]), 201);
    }
}