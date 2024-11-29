<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttachCouponQuoteRequest;
use App\Http\Requests\CreateQuoteRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Requests\UpdateQuoteRequest;
use App\Models\Coupon;
use App\Models\Quote;
use App\Services\EmailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PDO;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $quotes = Quote::where($request->except(['limit', 'page', "query_string",]));


        if ($request->exists("query_string")) {
            $query_string = $request->input("query_string");
            $quotes = $quotes->where(function ($query) use ($query_string) {
                $query->where('first_name', 'like', '%' . $query_string . '%')
                    ->orWhere('last_name', 'like', '%' . $query_string . '%')
                    ->orWhere('email', 'like', '%' . $query_string . '%')
                    ->orWhere('phone', 'like', '%' . $query_string . '%')
                    ->orWhere('zipcode', 'like', '%' . $query_string . '%')
                    ->orWhere('house_number', 'like', '%' . $query_string . '%')
                    ->orWhereHas('products.product', function ($q) use ($query_string) {
                        $q->where('name', 'like', "%$query_string%");
                    });
            });
        }


        $quotes = $quotes->orderBy('created_at', 'desc');

        if ($request->exists("limit")) {
            $quotes = $quotes->paginate($request->get("limit"));
        } else {
            $quotes = $quotes->get();
        }

        return response()->json($quotes, 201);
    }

    public function show(Quote $quote)
    {
        return response()->json($quote, 201);
    }

    public function store(StoreQuoteRequest $request)
    {
        $validated = $request->validated();

        $validated['quote_number'] = "OFF" . str_pad((Quote::max("id") + 1), 4, '0', STR_PAD_LEFT);
        $validated['origin'] = $request->header("Referer");

        // Create the quote
        $quote = Quote::create([
            'quote_number' => $validated['quote_number'],
            'category_id' => $validated['category_id'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'zipcode' => $validated['zipcode'],
            'house_number' => $validated['house_number'],
            'date_start' => $validated['date_start'],
            'date_end' => $validated['date_end'],
            'origin' => $validated['origin'],
        ]);

        if (!empty($validated['products']) && is_array($validated['products'])) {
            // Create quote product items
            foreach ($validated['products'] as $product) {
                $quote_item = $quote->products()->create([
                    'quote_id' => $quote->id,
                    'parent_id' => null,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                ]);

                if (!empty($product['children']) && is_array($product['children'])) {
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
        }

        return response()->json($quote->load(["products", 'bundles', 'coupons']), 201);
    }

    public function publish(Quote $quote)
    {
        $quote->is_published = true;
        $quote->save();

        return response()->json($quote, 201);
    }

    public function update(Quote $quote, UpdateQuoteRequest $request)
    {
        $validated = $request->validated();

        if (empty($quote->quote_number)) {
            $validated['quote_number'] = "OFF" . str_pad((Quote::max("id") + 1), 4, '0', STR_PAD_LEFT);
        }

        // Create the quote
        $quote->fill($validated)->save();

        return response()->json($quote->load(["products"]), 201);
    }

    public function destroy(Quote $quote)
    {
        $quote->delete();

        return response()->json("Quote is deleted", 201);
    }

    public function createQuote(CreateQuoteRequest $request)
    {
        $validated = $request->validated();

        $recaptcha = new \ReCaptcha\ReCaptcha("6LeOeiIqAAAAAJU8wUO7btG3JWZxQGa-DBMC8hZT");
        $recaptcha_resp = $recaptcha->verify($validated['recaptcha_key'], $_SERVER['REMOTE_ADDR']);

        if (!$recaptcha_resp->isSuccess())
            return response()->json(array(
                "error" => "Recaptcha is not authorized"
            ), 401);

        $validated['quote_number'] = "OFF" . str_pad((Quote::max("id") + 1), 4, '0', STR_PAD_LEFT);
        $validated['origin'] = $request->header("Referer");

        // Create the quote
        $quote = Quote::create([
            'quote_number' => $validated['quote_number'],
            'category_id' => $validated['category_id'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'zipcode' => $validated['zipcode'],
            'house_number' => $validated['house_number'],
            'date_start' => $validated['date_start'],
            'date_end' => $validated['date_end'],
            'origin' => $validated['origin'],
        ]);

        if (!empty($validated['products']) && is_array($validated['products'])) {
            // Create quote product items
            foreach ($validated['products'] as $product) {
                $quote_item = $quote->products()->create([
                    'quote_id' => $quote->id,
                    'parent_id' => null,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                ]);

                if (isset($validated['attributes']) && !empty($validated['attributes'])) {
                    foreach ($validated['attributes'] as $attr) {
                        $quote_item->attributesValues()->create([
                            'attribute_value_id' => $attr['attribute_value_id'],
                        ]);
                    }
                }

                if (!empty($product['children']) && is_array($product['children'])) {
                    foreach ($product['children'] as $child) {
                        $child_quote_item = $quote_item->children()->create([
                            'quote_id' => $quote->id,
                            'parent_id' => $quote_item->id,
                            'product_id' => $child['product_id'],
                            'quantity' => $child['quantity'],
                        ]);

                        if (isset($child['attributes']) && !empty($child['attributes'])) {
                            foreach ($child['attributes'] as $attr) {
                                $child_quote_item->attributesValues()->create([
                                    'attribute_value_id' => $attr['attribute_value_id'],
                                ]);
                            }
                        }
                    }
                }
            }
        }

        $this->publish($quote);

        return response()->json($quote->load(["products"]), 201);
    }

    public function sendEmail(Quote $quote){
        try {
            $emailService = new EmailService();
            $emailService->sendQuoteEmail($quote, "quote-created");
        } catch (\Throwable $th) {
            Log::error('Error in sending quote email: ' .  $th->getMessage());
        }

        return response()->json("Email is sent", 201);
    }

    public function attachCoupon(AttachCouponQuoteRequest $request, Quote $quote)
    {
        $validated = $request->validated();

        $coupon = Coupon::find($validated['coupon_id']);

        $today = Carbon::today();
        $coupon_expired_at = Carbon::parse($coupon->expired_at);

        if (
            !Quote::whereRelation('coupons', 'quote_id', $quote->id)->whereRelation('coupons', 'coupon_id', $coupon->id)->exists()
            && (empty($coupon->expired_at) || $coupon_expired_at->gte($today))
        ) {
            if (empty($coupon->usage_limit) || $coupon->usage_limit > $coupon->orders()->count()) {
                $quote->coupons()->attach($coupon);

                $quote->saveQuietly();
            } else {
                return response()->json([
                    "message" => "The usage limit is exceeded"
                ], 201);
            }
        }

        return response()->json($quote->load(['coupons']), 201);
    }

    public function detachCoupon(Quote $quote, Coupon $coupon)
    {
        if (Quote::whereRelation('coupons', 'coupon_id', $coupon->id)->exists()) {
            $quote->coupons()->detach($coupon);
            $quote->saveQuietly();
        }

        return response()->json($quote->load(['coupons']), 201);
    }
}