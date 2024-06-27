<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\Quote;
use App\Models\QuoteProductItem;
use Illuminate\Support\Facades\Log;

class QuoteController extends Controller
{

    public function store(StoreQuoteRequest $request)
    {
        $validated = $request->validated();

        // Create the quote
        $quote = Quote::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'zipcode' => $validated['zipcode'],
            'house_number' => $validated['house_number']
        ]);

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

        $quote->load(["products"]);

        return response()->json($quote, 201);
    }

    public function show(Quote $quote)
    {
        $quote->load(["products"]);
        return response()->json($quote, 201);
    }
}