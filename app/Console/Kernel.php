<?php

namespace App\Console;

use App\Mail\ReturnItems;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $today = Carbon::today();
            $yesterday = Carbon::yesterday();

            if ($today->isSunday()) {
                // If today is Sunday, don't send any emails
                return;
            }

            // If today is Monday, get orders from both Sunday and Monday
            if ($today->isMonday()) {
                $orders = Order::whereBetween('date_end', [$yesterday->subDay(), $today])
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
                Log::info('+++++++++++ Order: ' . $order->order_number);
                Mail::to($order->billingCustomer->email)->send(new ReturnItems($order));
            }
        })->daily();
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
