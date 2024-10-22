<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingMethodPackingItem extends Model
{
    use HasFactory;

    protected $table = "shipping_method_packing_items";

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        "count",
        "shipping_method_id",
        "item_number"
    ];

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, "shipping_method_id");
    }

    public function packageItems()
    {
        return $this->morphMany(PackageItem::class, 'packageable');
    }
}