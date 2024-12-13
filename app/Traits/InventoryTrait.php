<?php

namespace App\Traits;

use App\Models\Bundle;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

trait InventoryTrait
{

    public function getProductMonthStock(Product $product, int $month, int $year)
    {
        $start_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->startOfMonth()->startOfDay();
        $end_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->endOfMonth()->startOfDay();

        $previous_month_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->modify("-1 month");
        $next_month_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->modify("+1 month");

        $current_month = $start_date->format("m");

        $stock_month = [];
        for ($date = clone $start_date; $date <= $end_date; $date->addDay()) {
            $stock_month[$date->day] = $product->stock;
        }

        $orders = Order::where(function ($query) use ($previous_month_date, $next_month_date, $end_date) {
            $query->whereBetween("date_start", [$previous_month_date->startOfMonth(), $next_month_date->endOfMonth()])->orWhereBetween("date_end", [$previous_month_date->startOfMonth(), $end_date]);
        })->whereRelation("items", "product_id", "=", $product->id)->get();


        foreach ($orders as $order) {
            $order_item = $order->items->where('product_id', $product->id)->first();
            $shippingMethod = !empty($order->shippingMethod) ? $order->shippingMethod->method : null;

            $order_date_start = new Carbon($order->date_start);
            $order_date_start->modify("-" . (!empty($shippingMethod) ? $shippingMethod->admin_amount_days_before : 1) . " day");

            $order_date_end = new Carbon($order->date_end);
            $order_date_end->modify("+" . (!empty($shippingMethod) ? $shippingMethod->admin_amount_days_after : 1) . " day");

            if ($order_date_start->format("N") == 7) {
                $order_date_start->modify("-1 day");
            }

            if ($order_date_end->format("N") == 7) {
                $order_date_end->modify("+1 day");
            }

            if ($order_date_start->format("m") == $current_month || $order_date_end->format("m") == $current_month) {
                for ($date = clone $order_date_start; $date <= $order_date_end; $date->addDay()) {
                    if ($date->format("m") == $current_month) {
                        $stock_month[$date->day] -= $order_item->quantity;
                    }
                }
            }
        }

        // Find the orders that has the products that are in the bundles's child products
        $bundleOrders = Order::where(function ($query) use ($previous_month_date, $next_month_date, $end_date) {
            $query->whereBetween("date_start", [$previous_month_date->startOfMonth(), $next_month_date->endOfMonth()])->orWhereBetween("date_end", [$previous_month_date->startOfMonth(), $end_date]);
        })->whereHas('bundles', function ($query) use ($product) {
            // Bundle = {bundle: <BundleItem>, quanitty: 0 }, BundleItem = {products: [<Product>, <Product>]}, product has id
            $query->whereHas('bundle', function ($query) use ($product) {
                $query->whereHas('products', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                });
            });
        })->get();

        foreach ($bundleOrders as $order) {
            foreach ($order->bundles as $bundle) {
                $bundle_products = $bundle->bundle->products;
                $bundle_quantity = $bundle->quantity;

                foreach ($bundle_products as $bundle_product) {
                    if ($bundle_product->id == $product->id) {
                        Log::info($bundle_product);
                        $shippingMethod = !empty($order->shippingMethod) ? $order->shippingMethod->method : null;

                        $order_date_start = new Carbon($order->date_start);
                        $order_date_start->modify("-" . (!empty($shippingMethod) ? $shippingMethod->admin_amount_days_before : 1) . " day");

                        $order_date_end = new Carbon($order->date_end);
                        $order_date_end->modify("+" . (!empty($shippingMethod) ? $shippingMethod->admin_amount_days_after : 1) . " day");

                        if ($order_date_start->format("N") == 7) {
                            $order_date_start->modify("-1 day");
                        }

                        if ($order_date_end->format("N") == 7) {
                            $order_date_end->modify("+1 day");
                        }

                        if ($order_date_start->format("m") == $current_month || $order_date_end->format("m") == $current_month) {
                            for ($date = clone $order_date_start; $date <= $order_date_end; $date->addDay()) {
                                if ($date->format("m") == $current_month) {
                                    $stock_month[$date->day] -= $bundle_quantity * $bundle_product->pivot->quantity;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $stock_month;
    }

    // public function getBundleMonthStock(Bundle $bundle, int $month, int $year)
    // {
    //     $start_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->startOfMonth()->startOfDay();
    //     $end_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->endOfMonth()->startOfDay();

    //     $previous_month_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->modify("-1 month");
    //     $next_month_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->modify("+1 month");

    //     $current_month = $start_date->format("m");

    //     $stock_month = [];
    //     for ($date = clone $start_date; $date <= $end_date; $date->addDay()) {
    //         $stock_month[$date->day] = $bundle->stock;
    //     }

    //     $orders = Order::where(function ($query) use ($previous_month_date, $next_month_date, $end_date) {
    //         $query->whereBetween("date_start", [$previous_month_date->startOfMonth(), $next_month_date->endOfMonth()])->orWhereBetween("date_end", [$previous_month_date->startOfMonth(), $end_date]);
    //     })->whereRelation("bundles", "bundle_id", "=", $bundle->id)->get();

    //     foreach ($orders as $order) {
    //         $order_bundle = $order->bundles->where('bundle_id', $bundle->id)->first();
    //         $shippingMethod = $order->shippingMethod->method;

    //         $order_date_start = new Carbon($order->date_start);
    //         $order_date_start->modify("-" . $shippingMethod->admin_amount_days_before . " day");

    //         $order_date_end = new Carbon($order->date_end);
    //         $order_date_end->modify("+" . $shippingMethod->admin_amount_days_after . " day");

    //         if ($order_date_start->format("N") == 7) {
    //             $order_date_start->modify("-1 day");
    //         }

    //         if ($order_date_end->format("N") == 7) {
    //             $order_date_end->modify("+1 day");
    //         }

    //         if ($order_date_start->format("m") == $current_month || $order_date_end->format("m") == $current_month) {
    //             for ($date = clone $order_date_start; $date <= $order_date_end; $date->addDay()) {
    //                 if ($date->format("m") == $current_month) {
    //                     $stock_month[$date->day] -= $order_bundle->quantity;
    //                 }
    //             }
    //         }
    //     }

    //     return $stock_month;
    // }
}