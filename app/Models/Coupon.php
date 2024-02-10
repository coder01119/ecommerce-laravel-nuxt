<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'amount',
        'is_percentage',
        'usage_limit',
        'expired_at'
    ];

    protected $dates = ['expired_at'];

    public function orders() : BelongsToMany
    {
        return $this->belongsToMany(Order::class, "order_coupons");
    }

    public function woocommerceCoupon(): HasOne
    {
        return $this->hasOne(WoocommerceCoupon::class, "coupon_id");
    }
}