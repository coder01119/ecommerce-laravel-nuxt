<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use Illuminate\Http\Request;

class IntegrationController extends Controller
{
    public function index(){
        return response()->json(Integration::all(), 201);
    }

    public function show(string $slug){
        $integration = resolve($slug);

        return response()->json($integration->getIntegrationInstance(), 201);
    }

    public function setSettings(Request $request, string $slug){
        $integration = resolve($slug);

        $integration->saveSettings($request->settings, $request->enabled);

        return response()->json($integration->getIntegrationInstance(), 201);
    }
}