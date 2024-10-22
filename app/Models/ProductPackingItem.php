<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPackingItem extends Model
{
    use HasFactory;

    protected $table = "product_packing_items";

    protected $primaryKey = 'id';

    protected $fillable = [
        "name",
        "count",
        "product_id",
        "sort",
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