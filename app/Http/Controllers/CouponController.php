<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCouponRequest;
use App\Http\Requests\UpdateCouponRequest;
use App\Models\Coupon;
use App\Models\WoocommerceCoupon;
use App\Traits\OrderTrait;

class CouponController extends Controller
{
    use OrderTrait;

    public function index()
    {
        $coupons = Coupon::all();

        return response()->json($coupons, 201);
    }

    public function show(Coupon $coupon){
        return response()->json($coupon, 201);
    }

    public function getCouponByCode(Coupon $coupon){
        return response()->json($coupon, 201);
    }

    public function store(StoreCouponRequest $request){
        $validated = $request->validated();

        if($request->exists("save_quietly") && $validated['save_quietly']){
            $coupon = Coupon::withoutEvents(function () use ($validated) {
                $new_coupon = Coupon::create($validated);
                
                return $new_coupon;
            });
        }else{
            $coupon = Coupon::create($validated);
        }

        if($request->exists("woocommerce_id") && !empty($validated['woocommerce_id'])){
            $coupon->woocommerceCoupon()->save(new WoocommerceCoupon([
                "woocommerce_coupon_id" => $validated['woocommerce_id']
            ]));
        }

        return response()->json($coupon, 201);
    }

    public function update(UpdateCouponRequest $request, Coupon $coupon){
        $validated = $request->validated();

        if($request->exists("save_quietly") && $validated['save_quietly']){
            $coupon->fill($validated)->saveQuietly();
        }else{
            $coupon->fill($validated)->save();
        }

        foreach($coupon->orders()->get() as $order){
            $this->recalculateOrderDiscounts($order);
        }

        return response()->json($coupon, 201);
    }

    public function destroy(Coupon $coupon){
        $coupon->delete();

        return response()->json([
            "message" => "Coupon is deleted"
        ], 201);
    }
}