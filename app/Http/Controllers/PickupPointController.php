<?php

namespace App\Http\Controllers;

use App\Integrations\SjoeffIntegration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PickupPointController extends Controller
{
    public function index(Request $request)
    {
        $distributor = $request->input('distributor');
        $country = $request->input('country');
        $postalcode = $request->input('postalcode');

        $sjoeffIntegration  = new SjoeffIntegration();

        $pickupPoints = $sjoeffIntegration->getPickupPoints(
            $distributor,
            $country,
            $postalcode
        );

        return response()->json($pickupPoints, 201);
    }
}
