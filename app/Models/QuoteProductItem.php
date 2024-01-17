<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteProductItem extends Model
{
    use HasFactory;

    protected $table = "quote_product_items";

    protected $primaryKey = 'id';

    protected $fillable = [
        'quote_id',
        'product_id',
        "quantity",
        "price"
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Product::class, "quote_id");
    }
}
