<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetProductVolumeRequest;
use Carbon\Carbon;

use App\Models\Order;
use App\Models\OrderBundle;
use App\Models\OrderItem;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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

    public function indexPopularProducts(Request $request)
    {
        $date = $request->input('date');

        $popularProducts = OrderItem::whereNull('parent_id')
            ->where(function ($query) use ($date) {
                if ($date == 'Total') {
                    // No date filter
                    return $query;
                } elseif ($date == 'Today') {
                    $dateValue = today()->toDateString();
                    return $query->whereDate('created_at', $dateValue);
                } elseif ($date == 'Yesterday') {
                    $dateValue = today()->subDay()->toDateString();
                    return $query->whereDate('created_at', $dateValue);
                } elseif ($date == 'Last 7 Days') {
                    $dateValue = today()->subDays(7)->toDateString();
                    return $query->whereDate('created_at', '>=', $dateValue);
                } elseif ($date == 'Last 30 Days') {
                    $dateValue = today()->subDays(30)->toDateString();
                    return $query->whereDate('created_at', '>=', $dateValue);
                } elseif ($date == 'This Month') {
                    return $query->whereMonth('created_at', today()->month);
                } elseif ($date == 'Last Month') {
                    return $query->whereMonth('created_at', today()->subMonth()->month);
                }
            })
            ->groupBy('product_id')
            ->select('product_id', DB::raw('count(*) as total'))
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json(
            $popularProducts
        );
    }

    public function indexProductVolume(GetProductVolumeRequest $request)
    {
        $validated = $request->validated();

        $start = new DateTime($validated['start']);
        $end = new DateTime($validated['end']);
        $product_id = $validated['product_id'];
        $product_type = $validated['product_type'];

        $dates = [];
        $totals = [];

        $current_date = $start;
        if($product_type == "bundle"){
            while ($current_date <= $end) {
                $totals[] = intval(OrderBundle::whereDate("created_at", $current_date)
                    ->where("bundle_id", $product_id)
                    ->sum("quantity"));
                    
                $dates[] = $current_date->format('Y-m-d');
    
                $current_date = new DateTime($current_date->format('Y-m-d') . ' +1 day');
                $current_date->setTimezone(new DateTimeZone('UTC')); // Set timezone explicitly
            }
        }else{
            while ($current_date <= $end) {
                $totals[] = intval(OrderItem::whereDate("created_at", $current_date)
                    ->where("product_id", $product_id)
                    ->sum("quantity"));
                    
                $dates[] = $current_date->format('Y-m-d');
    
                $current_date = new DateTime($current_date->format('Y-m-d') . ' +1 day');
                $current_date->setTimezone(new DateTimeZone('UTC')); // Set timezone explicitly
            }
        }

        return response()->json([
            "dates" => $dates,
            "counts" => $totals
        ]);
    }
}