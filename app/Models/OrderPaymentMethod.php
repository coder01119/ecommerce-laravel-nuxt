<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderPaymentMethod extends Model
{
    use HasFactory;

    protected $table = "order_payment_method";

    protected $fillable = [
        'order_id',
        'payment_method_id',
        'transaction_id',
        'paid',
        'cost'
    ];

    protected $with = [
        'paymentMethod',
    ];

    public function paymentMethod() : BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, "payment_method_id");
    }

    public function order() : BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }
}