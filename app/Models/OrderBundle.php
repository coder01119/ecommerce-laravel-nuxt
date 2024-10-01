<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderBundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'bundle_id',
        'quantity',
        'total',
        'subtotal',
        'tax_total',
        'price'
    ];

    protected $with = [
        'bundle',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Bundle::class, "bundle_id");
    }
}
