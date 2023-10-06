<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
      "billing_customer_id",
      "shipping_customer_id",
      "date_start",
      "date_end",
      "status_id",
      "prev_status_id",
      "total"
    ];

    protected $with = [
        'status',
        'billing_customer',
        'shipping_customer',
        'items'
    ];

    public function status() : BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, "status_id");
    }

    public function billing_customer() : BelongsTo
    {
        return $this->belongsTo(Customer::class, "billing_customer_id");
    }

    public function shipping_customer() : BelongsTo
    {
        return $this->belongsTo(Customer::class, "shipping_customer_id");
    }

    public function items() : HasMany 
    {
        return $this->hasMany(OrderItem::class, "order_id");
    }

    public function shipping_method() : HasOne 
    {
        return $this->hasOne(OrderShipping::class, "order_id");
    }
}