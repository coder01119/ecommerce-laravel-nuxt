<?php 

namespace App\Traits;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

trait InventoryTrait{

    public function getMonthStock(Product $product, int $month, int $year){
        $start_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->startOfMonth()->startOfDay();
        $end_date = Carbon::createFromFormat('Y-m-d', $year . "-" . $month . "-01")->endOfMonth()->startOfDay();

        $stock_month = [];
        for($date = clone $start_date; $date <= $end_date; $date->addDay()){
            $stock_month[$date->day] = $product->stock;
        }

        $orders = Order::where(function($query) use ($start_date, $end_date){
            $query->whereBetween("date_start", [$start_date, $end_date])->
            orWhereBetween("date_end", [$start_date, $end_date]);
        })->
        whereRelation("items", "product_id", "=", $product->id)->
        get();

        
        foreach($orders as $order){
            $order_item = $order->items->where('product_id', $product->id)->first();
            $shippingMethod = $order->shipping_method->method;

            $order_date_start = new Carbon($order->date_start);
            $order_date_start->modify("-" . $shippingMethod->admin_amount_days_before . " day");

            $order_date_end = new Carbon($order->date_end);
            $order_date_end->modify("+" . $shippingMethod->admin_amount_days_after . " day");

            if($order_date_start->format("N") == 7){
                $order_date_end->modify("-1 day");
            }

            if($order_date_end->format("N") == 7){
                $order_date_end->modify("+1 day");
            }

            for($date = clone $order_date_start; $date <= $order_date_end; $date->addDay()){
                $stock_month[$date->day] -= $order_item->quantity;
            }
        }

        return $stock_month;
    }

}