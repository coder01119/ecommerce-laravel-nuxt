<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'stock',
        'price',
        'sale_price',
        'sale_start',
        'sale_end',
        'thumbnail',
        'description',
        "extra_day_price",
        "qr_code_url",
        "packing_name",
        "width",
        "height",
        "length",
        "weight",
        "youtube_url",
        "short_name",
        "min_order_count",
        "max_order_count",
        "sort",
        "is_rent"
    ];

    protected $with = [
        "packingItems",
        "reserveItems",
        "attributeValues",
        "upsells",
        "parentProducts",
        "prices",
        "category"
    ];

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (!empty($value)) ? asset("storage/" . $value) : null,
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, "category_id");
    }

    public function parentProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, "children_products", "children_id", "parent_id");
    }

    public function childrenProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, "children_products", "parent_id", "children_id");
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class, "products_attribute_values", "product_id", "value_id");
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, "product_id");
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class, "product_id")->orderBy("price", "DESC");
    }

    public function packingItems(): HasMany
    {
        return $this->hasMany(ProductPackingItem::class, "product_id");
    }

    public function reserveItems(): HasMany
    {
        return $this->hasMany(ProductReserveItem::class, "product_id");
    }

    public function upsells(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, "upsells", "product_id", "upsell_id");
    }

    public function bundles(): BelongsToMany
    {
        return $this->belongsToMany(Bundle::class, "bundle_product", "product_id", "bundle_id");
    }

    public function packageItems()
    {
        return $this->morphMany(PackageItem::class, 'packageable');
    }
}