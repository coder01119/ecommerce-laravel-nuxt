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
        // $schedule->command('inspire')->hourly();
        $schedule->call(function () {
            $orders = Order::where('date_end', Carbon::yesterday())
                ->whereNotIn('status_id', [5, 10, 11])
                ->get();

            Log::info('+++++++ Job: Orders: ' . $orders->count());

            foreach ($orders as $order) {
                Log::info('+++++++++++ Order: ' . $order->id);
                // $order->billingCustomer->email
                Mail::to("be1512t6@gmail.com")->send(new ReturnItems($order));
            }
        })->dailyAt('08:10'); // dailyAt('05:00')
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
