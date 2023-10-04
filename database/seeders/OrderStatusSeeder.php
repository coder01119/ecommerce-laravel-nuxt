<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $default_color = "#888888";
        $default_statuses = [
            "pending-payment" => "Pending payment",
            "processing" => "Processing",
            "retour-ontvangen" => "Retour ontvangen",
            "gecontroleerd" => "Gecontroleerd",
            "unfinished-order" => "Unfinished order",
            "packed-order" => "Packed order",
            "on-hold" => "On hold",
            "onderweg" => 'Onderweg',
            "cancelled" => "Cancelled",
            "refunded" => "Refunded",
            "failed" => "Failed",
            "pending-quote" => "Pending Quote",
            "expired-quote" => "Expired Quote",
            "accepted-quote" => "Accepted Quote",
            "rejected-quote" => "Rejected Quote"
        ];

        foreach($default_statuses as $status_slug => $status_name){
            OrderStatus::create([
                "slug" => $status_slug,
                "name" => $status_name,
                "color" => $default_color
            ]);
        }
    }
}