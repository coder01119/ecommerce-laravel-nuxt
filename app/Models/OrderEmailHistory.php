<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderEmailHistory extends Model
{
    use HasFactory;

    protected $table = "order_emails_history";

    protected $fillable = [
        "order_id",
        "slug",
        "name",
        "receiver",
    ];

    protected $with = [];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, "order_id");
    }
}
