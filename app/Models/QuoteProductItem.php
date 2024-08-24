<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteProductItem extends Model
{
    use HasFactory;

    protected $table = "quote_product_items";

    protected $primaryKey = 'id';

    protected $fillable = [
        'quote_id',
        'parent_id',
        'product_id',
        "quantity",
    ];

    protected $with = [
        "children",
        "product"
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(QuoteProductItem::class, "parent_id");
    }

    public function children(): HasMany
    {
        return $this->hasMany(QuoteProductItem::class, "parent_id");
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Product::class, "quote_id");
    }

    public function attributesValues(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class, "quote_item_attribute_value", "quote_item_id")->withTimestamps();
    }
}