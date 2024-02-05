<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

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

    
}