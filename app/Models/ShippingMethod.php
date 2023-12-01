<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    protected $table = "shipping_methods";

    protected $fillable = [
        "name",
        "cost",
        "amount_days_before",
        "amount_days_after",
        "admin_amount_days_before",
        "admin_amount_days_after",
    ];
}
