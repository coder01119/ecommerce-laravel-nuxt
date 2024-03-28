<?php

namespace App\Observers;

use App\Models\Coupon;
use App\Models\WoocommerceCoupon;
use Exception;
use Illuminate\Support\Facades\Log;

class CouponObserver
{
    public function created(Coupon $coupon): void
    {
        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled() && !$coupon->woocommerceCoupon()->exists()) {
                $coupon_data = [
                    "code" => $coupon->code,
                    "amount" => strval($coupon->amount),
                    "discount_type" => $coupon->is_percentage ? "percent" : "fixed_cart",
                    "date_experies" => $coupon->expired_at,
                    "usage_limit" => $coupon->usage_limit,
                    "meta_data" => [
                        [
                            "key" => "huurbijdaniek_admin_panel_coupon_id",
                            "value" => $coupon->id
                        ]
                    ]
                ];

                try {
                    $woocommerce_coupon = $woocommerce->sendRequest("coupons/", $coupon_data, "POST");

                    if (!empty($woocommerce_coupon->id)) {
                        $coupon->woocommerceCoupon()->save(new WoocommerceCoupon([
                            "woocommerce_coupon_id" => $woocommerce_coupon->id
                        ]));
                    }
                } catch (Exception $e) {
                    Log::error($e->getMessage());
                }
            }
        } catch (\Throwable $th) {
            Log::error("CouponObserver-Created Error: " . $th->getMessage());
        }
    }

    public function updated(Coupon $coupon): void
    {
        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled() && $coupon->woocommerceCoupon()->exists()) {
                $coupon_data = [
                    "code" => $coupon->code,
                    "amount" => strval($coupon->amount),
                    "discount_type" => $coupon->is_percentage ? "percent" : "fixed_cart",
                    "date_experies" => $coupon->expired_at,
                    "usage_limit" => $coupon->usage_limit,
                ];

                $woocommerce_coupon = $coupon->woocommerceCoupon()->first();

                try {
                    $woocommerce->sendRequest("coupons/" . $woocommerce_coupon->woocommerce_coupon_id, $coupon_data, "PUT");
                } catch (Exception $e) {
                }
            }
        } catch (\Throwable $th) {
            Log::error("CouponObserver-Updated Error: " . $th->getMessage());
        }
    }

    public function deleting(Coupon $coupon): void
    {
        try {
            $woocommerce = resolve("woocommerce");

            if ($woocommerce->getEnabled() && $coupon->woocommerceCoupon()->exists()) {
                $woocommerce_coupon = $coupon->woocommerceCoupon()->first();


                try {
                    $woocommerce->sendRequest("coupons/" . $woocommerce_coupon->woocommerce_coupon_id, array(
                        "force" => true
                    ), "DELETE");
                } catch (Exception $e) {
                }
            }
        } catch (\Throwable $th) {
            Log::error("CouponObserver-Deleting Error: " . $th->getMessage());
        }
    }
}
