<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteBundleRequest;
use App\Http\Requests\UpdateQuoteBundleRequest;
use App\Models\Quote;
use App\Models\QuoteBundle;
use Illuminate\Support\Facades\Log;

class QuoteBundleController extends Controller
{
    public function index(Quote $quote)
    {
        return response()->json($quote->bundles, 201, array(
            "Connection" => "close"
        ));
    }

    public function show(QuoteBundle $quote_bundle)
    {
        return response()->json($quote_bundle, 201, array(
            "Connection" => "close"
        ));
    }

    public function store(StoreQuoteBundleRequest $request, Quote $quote)
    {
        $validated = $request->validated();

        if ($validated['quantity'] <= 0)
            return response()->json($quote->load("bundles"), 200);

            $validated['quote_id'] = $quote->id;
            $quote->bundles()->create($validated);

        return response()->json($quote->load("bundles"), 200);
    }

    public function update(UpdateQuoteBundleRequest $request, Quote $quote, QuoteBundle $quote_bundle)
    {
        $quote_bundle->fill($request->all())->save();

        return response()->json($quote->load(["bundles"]), 200, array(
            "Connection" => "close"
        ));
    }

    public function destroy(Quote $quote, QuoteBundle $quote_bundle)
    {
        $quote_bundle->delete();

        return response()->json($quote->load(["bundles"]), 201, array(
            "Connection" => "close"
        ));
    }
}