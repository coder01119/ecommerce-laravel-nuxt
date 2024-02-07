<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'order_id',
        'product_id',
        'quantity',
        'total',
        'subtotal',
        'tax_total',
        'price'
    ];

    protected $with = [
        'product'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class, "parent_id");
    }

    public function children(): HasMany
    {
        return $this->hasMany(OrderItem::class, "parent_id");
    }
}