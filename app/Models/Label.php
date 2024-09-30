<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Label extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'waybill', 
        'order_id', 
        'shipment_id', 
        'carrier_code', 
        'carrier_title',
        'is_return'
    ];
}