<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Models\Order;
use App\Models\PackageItem;
use App\Models\Shipment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShipmentController extends Controller
{
    public function downloadLabels(Shipment $shipment)
    {
        $return = null;

        try {
            $boekuwzending = resolve("boekuwzending");

            $return = $boekuwzending->downloadLabel($shipment->shipment_number);
        } catch (Exception $e) {
            Log::error("Error downloading Boekuwzending Label: " . $e->getMessage());
        }

        return $return;
    }
}