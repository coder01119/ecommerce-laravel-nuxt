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

        $quote->products()->create([
            'quote_id' => $quote->id,
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
        ]);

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