<?php

namespace App\Console;

use App\Models\Order;
use App\Services\EmailService;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {

        $schedule->call(function () {
            $this->sendReturnItemsEmails();
            $this->sendPickupReadyEmails();
        })->daily();
    }

    protected function sendReturnItemsEmails()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $emailService = new EmailService();

        if ($today->isSunday()) {
            // If today is Sunday, don't send any emails
            return;
        }

        // If today is Monday, get orders from both Sunday and Monday
        if ($today->isMonday()) {
            $orders = Order::whereBetween('date_end', [$yesterday->subDay(), $yesterday])
                ->whereNotIn('status_id', [5, 10, 11])
                ->get();
        } else {
            // Otherwise, just get orders from yesterday
            $orders = Order::where('date_end', $yesterday)
                ->whereNotIn('status_id', [5, 10, 11])
                ->get();
        }

        Log::info('+++++++ Job: Orders: ' . $orders->count());

        foreach ($orders as $order) {
            $emailService->sendOrderEmail($order, "return-items");
        }
    }


    // We send an email to the customer when the order status is Verwerken(id:3) and 7 days before the date_start is today, and shipping method is Afhalen(id:2)
    protected function sendPickupReadyEmails()
    {

        Log::info('+++++++ Job: sendPickupReadyEmails');

        $today = Carbon::today();

        // 7 days later from today
        $sevenDaysLater = Carbon::today()->addDays(7);

        $emailService = new EmailService();

        if ($today->isSunday() || $today->isSaturday()) {
            // If today is Sunday or Saturday, don't send any emails
            return;
        }

        if ($today->isMonday()) {
            // check shipping method is Afhalen(id:2) order.shipping_method.method.id == 2
            $orders = Order::whereBetween('date_start', [$sevenDaysLater->subDay(2), $sevenDaysLater])
                ->whereIn('status_id', [3])
                ->whereHas('shippingMethod', function ($query) {
                    $query->where('shipping_method_id', 2);
                })
                ->get();
        } else {
            // Otherwise, just get orders from today
            $orders = Order::where('date_start', $sevenDaysLater)
                ->whereIn('status_id', [3])
                ->whereHas('shippingMethod', function ($query) {
                    $query->where('shipping_method_id', 2);
                })
                ->get();
        }

        Log::info('+++++++ Job: Orders: ' . json_encode($orders));

        foreach ($orders as $order) {
            $emailService->sendOrderEmail($order, "pickup-ready-notify");
        }
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
