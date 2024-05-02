<?php 

namespace App\Traits;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

trait InventoryTrait{

    public function getMonthStock(Product $product, int $month, int $year){
        $month_date = new Carbon($year . "-" . $month . "-1");

        $orders = Order::where(function($query) use ($month_date) {
            $query->whereBetween("date_start", [
                $month_date->startOfMonth(),
                $month_date->endOfMonth()
            ])->orWhereBetween("date_end", [
                $month_date->startOfMonth(),
                $month_date->endOfMonth()
            ]);
        })->get();

        return $month_date->startOfMonth();
    }

}