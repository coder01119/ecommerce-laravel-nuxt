<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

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
        'shipping_customer'
    ];

    public function prev_status() : BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, "prev_status_id");
    }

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
}