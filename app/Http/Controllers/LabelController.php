<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LabelController extends Controller
{
    public function download(Label $label){
        $label = null;

        try {
            $boekuwzending = resolve("boekuwzending");
            
            $label = $boekuwzending->downloadLabel($label);
        } catch (Exception $e) {
            Log::error("Error downloading Boekuwzending Label: " . $e->getMessage());
        }

        return response()->json($label, 201);
    }
}