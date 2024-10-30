<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingMethod extends Model
{
    use HasFactory;

    protected $table = "shipping_methods";

    protected $fillable = [
        "name",
        "cost",
        "amount_days_before",
        "amount_days_after",
        "admin_amount_days_before",
        "admin_amount_days_after",
        "watermark",
        "service_code",
        "sort",
        "width",
        "height",
        "weight",
        "length"
    ];


    protected $with = [
        'packingItems',
    ];

    public function packingItems(): HasMany
    {
        return $this->hasMany(ShippingMethodPackingItem::class, "shipping_method_id");
    }
}