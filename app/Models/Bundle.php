<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Bundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'thumbnail',
        'price',
        'extra_day_price',
        'full_name',
        'category_id',
        'is_rent'
    ];

    protected $with = [
        "products",
        "upsells",
    ];

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (!empty($value)) ? asset("storage/" . $value) : null,
        );
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, "bundle_product", "bundle_id", "product_id")->withPivot("quantity");
    }

    public function upsells(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, "bundle_upsells", "bundle_id", "upsell_id");
    }
}