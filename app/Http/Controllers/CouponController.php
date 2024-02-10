<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCouponRequest;
use App\Http\Requests\UpdateCouponRequest;
use App\Models\Coupon;
use App\Models\WoocommerceCoupon;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::all();

        return response()->json($coupons, 201);
    }

    public function show(Coupon $coupon){
        return response()->json($coupon, 201);
    }

    public function store(StoreCouponRequest $request){
        $validated = $request->validated();

        $coupon = Coupon::create($validated);

        if($request->exists("woocommerce_id") && !empty($validated['woocommerce_id'])){
            $coupon->woocommerceCoupon()->save(new WoocommerceCoupon([
                "woocommerce_coupon_id" => $validated['woocommerce_id']
            ]));
        }

        return response()->json($coupon, 201);
    }

    public function update(UpdateCouponRequest $request, Coupon $coupon){
        $validated = $request->validated();

        $coupon->fill($validated)->save();
        return response()->json($coupon, 201);
    }

    public function destroy(Coupon $coupon){
        $coupon->delete();

        return response()->json([
            "message" => "Coupon is deleted"
        ], 201);
    }
}