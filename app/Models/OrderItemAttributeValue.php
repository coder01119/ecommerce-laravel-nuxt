<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemAttributeValue extends Model
{
    use HasFactory;

    protected $table = "order_item_attribute_value";

    protected $fillable = [
        'order_item_id',
        'attribute_value_id'
    ];
}