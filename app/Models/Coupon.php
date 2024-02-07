<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'amount',
        'is_percentage',
        'usage_limit',
        'experied_at'
    ];

    public function orders() : BelongsToMany{
        return $this->belongsToMany(Order::class, "order_coupons");
    }
}