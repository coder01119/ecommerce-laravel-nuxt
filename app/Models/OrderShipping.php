<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderShipping extends Model
{
    use HasFactory;

    protected $table = "order_shipping";

    protected $fillable = [
        "order_id",
        "shipping_method_id",
        "total",
        "tax_total",
        "data"
    ];

    protected $with = [
        'method',
    ];

    protected function data(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => json_decode($value)
        );
    }

    public function method(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, "shipping_method_id");
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }
}
