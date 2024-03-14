<?php

namespace App\Jobs;

use Illuminate\Http\Request;
use Spatie\WebhookClient\WebhookConfig;

class WebhookSignatureValidator implements \Spatie\WebhookClient\SignatureValidator\SignatureValidator
{
    public function isValid(Request $request, WebhookConfig $config): bool
    {
        return true;
    }
}
