<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    ];

    protected $with = [
        "statuses"
    ];

    const TYPE_NULL = 0,
        TYPE_CREATED = 1,
        TYPE_LABELS_CREATED = 2,
        TYPE_COMPLETED = 3,
        TYPE_CANCELLED = 4,
        TYPE_PRINTED = 5,
        TYPE_LABELS_REQUESTED = 6,
        TYPE_PACKAGE_SORTING = 7,
        TYPE_PACKAGE_IN_TRANSIT = 8,
        TYPE_PACKAGE_DELIVERED = 9,
        TYPE_LABEL_SCANNED = 10,
        TYPE_LABELS_PRINTED = 11,
        TYPE_AT_PICKUP_POINT = 12,
        TYPE_LABEL_PICKED_UP = 13,
        TYPE_LABEL_REJECTED = 14,
        TYPE_LABEL_RETURN_IN_TRANSIT = 15,
        TYPE_LABEL_RETURN_DELIVERED = 16;

    const BUZ_STATUSES = array(
        "created" => 2,
        "scanned" => 10,
        "in_transit" => 8,
        "at_customs" => 11,
        "delivered" => 9,
        "at_pickup_point" => 12,
        "picked_up" => 13,
        "rejected" => 14,
        "return_in_transit" => 15,
        "return_delivered" => 16,
        "missing" => 17,
        "canceled" => 4,
    );

    public function statuses(): HasMany {
        return $this->hasMany(LabelStatusesHistory::class, 'label_id');
    }
}