<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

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
        Log::info('** Webhook received' . json_encode($data));
        $type = $data['type'];

        try {
            $client = new Client();

            $response = $client->request('POST', 'https://discord.com/api/webhooks/1217864338187227147/7xvpdWt87jRkzpuhaeDFT5tcR5fbpQsmJMYCMwTLf_-nIZ27e_UrM3Vt5vAlyKaSJdhl', [
                'json' => [
                    'content' => ":fire: " . $data['value']['package']['order_number'] . " " . $type . ' ```' . json_encode($data) . '```'
                ]
            ]);

            Log::info('** Response from Discord ' . $response->getBody());
        } catch (\Throwable $th) {
            Log::info('** Error in Send Ddata to Discord ' . json_encode($th));
        }

        switch ($type) {
            case 'label-updated':
            case 'label-created':
                Log::info('**** Webhook type: ' . $type);
                $value = $data['value'];

                $orderNumber = $value['package']['order_number'];
                $order = Order::where('order_number', $orderNumber)->first();

                if (!$order) {
                    Log::info('****** Order not found: ' . $orderNumber);
                    return;
                }
                Log::info('****** Order found: ' . json_encode($order));

                $waybill = $value['waybill'];
                $order->waybill = $waybill;

                $currentStatus = $value['package']['current_status'];
                $statusId = $this->mapSjoeffStatusIdToSelfId($currentStatus);
                Log::info('**** Status ID: ' . $statusId);

                if ($statusId) {
                    Log::info('****** Order status from ' . $order->status_id . " to " . $statusId);
                    if ($order->status_id != $statusId) {
                        Log::info('******** Different Order Status from ' . $order->status_id . " to " . $statusId);
                        $order->status_id = $statusId;

                        Log::info('******** Updated order status to ' . $statusId);
                        OrderStatusHistory::create([
                            "order_id" => $order->id,
                            "status_id" => $statusId
                        ]);
                        Log::info('******** Created Order Status History ');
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
