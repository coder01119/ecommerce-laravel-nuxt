<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WoocommerceCoupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'coupon_id',
        'woocommerce_coupon_id'
    ];
}