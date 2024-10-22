<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReserveItem extends Model
{
    use HasFactory;

    protected $table = "product_reserve_items";

    protected $primaryKey = 'id';

    protected $fillable = [
        "start_threshold",
        "end_threshold",
        "rule",
        "reserve_name",
        "product_id",
        "item_number"
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function packageItems()
    {
        return $this->morphMany(PackageItem::class, 'packageable');
    }
}