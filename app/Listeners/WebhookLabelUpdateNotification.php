<?php

namespace App\Listeners;

use App\Events\WebhookLabelUpdate;
use App\Models\Shipment;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class WebhookLabelUpdateNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(WebhookLabelUpdate $event): void
    {
        $payload = $event->webhookCall->payload;
        $data = $payload['data'];

        Log::info("Received webhook from Buz: " . print_r($event->webhookCall->payload, true));
        Log::info("Received webhook for shipment: " . $data['shipment_id']);

        $shipment = Shipment::all()->where('shipment_number', $data['shipment_id'])->first();

        if(!$shipment){
            return;
        }

        try{
            $boekuwzending = resolve("boekuwzending");
            
            $boekuwzending->handleLabelUpdate($shipment, $data);
        }catch (Exception $e) {
            Log::error("Error creating Boekuwzending Shipment: " . $e->getMessage());
        }
    }
}