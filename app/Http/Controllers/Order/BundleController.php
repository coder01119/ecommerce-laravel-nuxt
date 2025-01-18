<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderBundleRequest;
use App\Http\Requests\UpdateOrderBundleRequest;
use App\Models\Bundle;
use App\Models\Order;
use App\Models\OrderBundle;
use App\Models\Product;
use DateTime;

class BundleController extends Controller
{
    public function index(Order $order)
    {
        return response()->json($order->bundles, 201, array(
            "Connection" => "close"
        ));
    }

    public function show(OrderBundle $order_bundle)
    {
        return response()->json($order_bundle->load(['product', 'parent', 'children']), 201, array(
            "Connection" => "close"
        ));
    }

    public function store(StoreOrderBundleRequest $request, Order $order)
    {
        $validated = $request->validated();

        if ($validated['quantity'] <= 0)
            return response()->json($order->load("bundles"), 200);


        $bundle = Bundle::find($validated["bundle_id"]);

        $bundle_price = $bundle->price;

        $validated["price"] = $bundle_price;

        $order_bundle_final_price = $validated["quantity"] * $validated["price"];
        $order_bundle_subtotal = $order_bundle_final_price;

        if($bundle->is_rent){
            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);
            $days_interval = $date_start->diff($date_end);
    
            if (!empty($bundle->extra_day_price) && ($bundle->extra_day_price > 0)) {
                $order_bundle_subtotal += $days_interval->d * $bundle->extra_day_price * $validated["quantity"];
            } else {
                $order_bundle_subtotal += $days_interval->d * ($order_bundle_final_price / 2);
            }
        }

        $validated['subtotal'] = $order_bundle_subtotal;
        $order_bundle_total = $order_bundle_subtotal;

        foreach ($order->coupons as $coupon) {
            if ($coupon->is_percentage) {
                $order_bundle_total -= $order_bundle_total * ($coupon->amount / 100);
            }
        }

        $validated['total'] = $order_bundle_total;
        $validated['tax_total'] = $order_bundle_total - ($order_bundle_total / 1.21);

        $order_bundle = new OrderBundle($validated);
        $order->bundles()->save($order_bundle);

        $order->subtotal += $order_bundle->subtotal;
        $order->total += $order_bundle->total;

        $order->saveQuietly();


        return response()->json($order->load("bundles"), 200);
    }

    public function update(UpdateOrderBundleRequest $request, Order $order, OrderBundle $order_bundle)
    {
        if ($request->get("bundle_id") != $order_bundle->bundle->id || $request->get("quantity") != $order_bundle->quantity) {
            // Determine the new price
            if (!empty($request->get("bundle_id"))) $bundle = Product::find($request->get("bundle_id"));
            else $bundle = $order_bundle->bundle;

            $new_final_price = $request->get("quantity") * $order_bundle->price;
            $new_subtotal = $new_final_price;

            if($bundle->is_rent){
                $date_start = new DateTime($order->date_start);
                $date_end = new DateTime($order->date_end);
                $days_interval = $date_start->diff($date_end);

                if (!empty($bundle->extra_day_price) && ($bundle->extra_day_price > 0)) {
                    $new_subtotal += $days_interval->d * $bundle->extra_day_price * $request->get("quantity");
                } else {
                    $new_subtotal += $days_interval->d * ($new_final_price / 2);
                }
            }

            $new_total = $new_subtotal;

            foreach ($order->coupons as $coupon) {
                if ($coupon->is_percentage) {
                    $new_total -= $new_total * ($coupon->amount / 100);
                }
            }

            $bundle_total_diff = $new_total - $order_bundle->total;
            $bundle_subtotal_diff = $new_subtotal - $order_bundle->subtotal;

            $order->subtotal += $bundle_subtotal_diff;
            $order->total += $bundle_total_diff;

            $request->merge([
                "total" => $new_total,
                "subtotal" => $new_subtotal,
                "tax_total" => $new_total - ($new_total / 1.21)
            ]);
        }

        $order->saveQuietly();

        $order_bundle->fill($request->all())->save();

        return response()->json($order->load(["bundles"]), 200, array(
            "Connection" => "close"
        ));
    }

    public function destroy(Order $order, OrderBundle $order_bundle)
    {
        $order->subtotal -= $order_bundle->subtotal;
        $order->total -= $order_bundle->total;

        $order_bundle->delete();
        $order->save();

        return response()->json($order->load(["bundles"]), 201, array(
            "Connection" => "close"
        ));
    }
}