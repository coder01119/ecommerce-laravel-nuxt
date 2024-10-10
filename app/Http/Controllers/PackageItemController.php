<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePackageItemRequest;
use App\Models\PackageItem;
use Illuminate\Http\Request;

class PackageItemController extends Controller
{
    public function update(UpdatePackageItemRequest $request, PackageItem $package_item)
    {
        $validated = $request->validated();

        $package_item->fill($validated)->save();

        return response()->json($package_item, 201);
    }
}