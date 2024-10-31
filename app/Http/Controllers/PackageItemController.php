<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePackageItemRequest;
use App\Models\PackageItem;
use Illuminate\Http\Request;

class PackageItemController extends Controller
{
    public function scanPackageItem (PackageItem $packageItem){

        if($packageItem->count_scanned != $packageItem->quantity){
            $packageItem->count_scanned += 1;
            $packageItem->save();
        }

        return response()->json($packageItem, 201);
    }
}