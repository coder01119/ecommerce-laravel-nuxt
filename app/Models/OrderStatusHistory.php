<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    use HasFactory;
    
    protected $table = "order_statuses_history";

    protected $fillable = [
        "order_id",
        "status_id"
    ];

    protected $with = [
        'orderStatus'
    ];

    public function orderStatus() : BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, "status_id");
    }

    public function order() : BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }
}