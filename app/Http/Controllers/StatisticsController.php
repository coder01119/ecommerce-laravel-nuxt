<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{

    public function orders()
    {
        $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek();
        $endOfLastWeek = Carbon::now()->subWeek()->endOfWeek();
        $startOfThisWeek = Carbon::now()->startOfWeek();
        $endOfThisWeek = Carbon::now()->endOfWeek();
        $lastWeekOrderCount = Order::whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])->count();
        $lastWeekOrderAmount = Order::whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])->sum('total');
        $thisWeekOrderCount = Order::whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])->count();
        $thisWeekOrderAmount = Order::whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])->sum('total');

        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();
        $startOfThisMonth = Carbon::now()->startOfMonth();
        $endOfThisMonth = Carbon::now()->endOfMonth();
        $lastMonthOrderCount = Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $lastMonthOrderAmount = Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total');
        $thisMonthOrderCount = Order::whereBetween('created_at', [$startOfThisMonth, $endOfThisMonth])->count();
        $thisMonthOrderAmount = Order::whereBetween('created_at', [$startOfThisMonth, $endOfThisMonth])->sum('total');

        $yesterday = Carbon::yesterday();
        $today = Carbon::today();
        $yesterdayOrderCount = Order::whereDate('created_at', $yesterday)->count();
        $yesterdayOrderAmount = Order::whereDate('created_at', $yesterday)->sum('total');
        $todayOrderCount = Order::whereDate('created_at', $today)->count();
        $todayOrderAmount = Order::whereDate('created_at', $today)->sum('total');

        $totalCount = Order::all()->count();
        $totalAmount = Order::sum('total');

        $paidCount = Order::whereHas('paymentMethod', function ($query) {
            $query->where('paid', true);
        })->count();
        $paidAmount = Order::whereHas('paymentMethod', function ($query) {
            $query->where('paid', true);
        })->sum('total');

        $unpaidCount = Order::whereHas('paymentMethod', function ($query) {
            $query->where('paid', false);
        })->count();
        $unpaidAmount = Order::whereHas('paymentMethod', function ($query) {
            $query->where('paid', false);
        })->sum('total');

        return response()->json([
            'totalCount' => $totalCount,
            'totalAmount' => $totalAmount,
            'paidCount' => $paidCount,
            "paidAmount" => $paidAmount,
            'unpaidCount' => $unpaidCount,
            'unpaidAmount' => $unpaidAmount,
            "lastWeekOrderCount" => $lastWeekOrderCount,
            "lastWeekOrderAmount" => $lastWeekOrderAmount,
            "thisWeekOrderCount" => $thisWeekOrderCount,
            "lastMonthOrderCount" => $lastMonthOrderCount,
            "lastMonthOrderAmount" => $lastMonthOrderAmount,
            "thisMonthOrderCount" => $thisMonthOrderCount,
            "thisMonthOrderAmount" => $thisMonthOrderAmount,
            "thisWeekOrderAmount" => $thisWeekOrderAmount,
            "yesterdayOrderCount" => $yesterdayOrderCount,
            "yesterdayOrderAmount" => $yesterdayOrderAmount,
            "todayOrderCount" => $todayOrderCount,
            "todayOrderAmount" => $todayOrderAmount,
        ], 201);
    }

    public function indexPopularProducts()
    {
        $popularProducts = OrderItem::whereNull('parent_id')
            ->groupBy('product_id')
            ->select('product_id', DB::raw('count(*) as total'))
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json(
            $popularProducts
        );
    }
}
