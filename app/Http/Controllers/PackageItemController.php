<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePackageItemRequest;
use App\Models\PackageItem;
use Illuminate\Http\Request;

class PackageItemController extends Controller
{
    public function scanPackageItem (PackageItem $packageItem){
        $packageItem->scanned = true;
        $packageItem->save();
    }
}