<?php

namespace App\Jobs;

use App\Events\WebhookLabelUpdate;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class ProcessWebhookJobLabelUpdate extends ProcessWebhookJob 
{
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Getting ProcessWebhookJobLabelUpdate event from BUZ" . json_encode($this->webhookCall));

        event(new WebhookLabelUpdate($this->webhookCall));
    }
}