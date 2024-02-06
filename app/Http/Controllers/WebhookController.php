<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle_sjoeff_webhook(Request $request)
    {
        $data = $request->all();
        Log::info('*********** Webhook received', ['data' => $data]);
        return response()->json(['message' => 'Webhook received']);
    }
}
