<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderStatus extends Model
{
    use HasFactory;

    protected $table = "orders_statuses";

    protected $fillable = [
        'slug',
        'name',
        'color',
        "show_in_calendar"
    ];

    protected $appends = [
        'orders_amount'
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, "status_id");
    }

    public function getOrdersAmountAttribute()
    {
        return $this->orders()->count();
    }
}
