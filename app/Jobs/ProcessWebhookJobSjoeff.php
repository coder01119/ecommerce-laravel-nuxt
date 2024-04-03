<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;
use Spatie\WebhookClient\Models\WebhookCall;

class ProcessWebhookJobSjoeff extends ProcessWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public WebhookCall $webhookCall;

    /**
     * Create a new job instance.
     */
    public function __construct(WebhookCall $webhookCall)
    {
        $this->webhookCall = $webhookCall;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = $this->webhookCall->payload;
        $type = $data['type'];

        switch ($type) {
            case 'label-updated':
            case 'label-created':
                Log::info("Webhook Received: " . $type . ' - ' . $data['value']['package']['order_number'] . ' - ' . json_encode($data));
                $value = $data['value'];

                $orderNumber = $value['package']['order_number'];
                $order = Order::where('order_number', $orderNumber)->first();

                if (!$order) {
                    return;
                }

                $waybill = $value['waybill'];
                $order->waybill = $waybill;

                $currentStatus = $value['package']['current_status'];
                $statusId = $this->mapSjoeffStatusIdToSelfId($currentStatus);

                if ($statusId) {
                    if ($order->status_id != $statusId) {
                        $order->status_id = $statusId;

                        OrderStatusHistory::create([
                            "order_id" => $order->id,
                            "status_id" => $statusId
                        ]);
                    }
                }

                $order->save();
                break;
            default:
                break;
        }
    }

    private function mapSjoeffStatusIdToSelfId($statusId)
    {
        // Define the mapping of status IDs to slugs
        $statusMapping = [
            2 => 'onderweg',
            3 => 'onderweg',
            4 => 'cancelled',
            7 => 'onderweg-terug',
            8 => 'onderweg-terug',
            9 => 'gecontroleerd',
        ];

        // Check if the status ID exists in the mapping
        if (isset($statusMapping[$statusId])) {
            $status = OrderStatus::where('slug', $statusMapping[$statusId])->first();

            if ($status) {
                return $status->id;
            }
        }

        return null;
    }
}
