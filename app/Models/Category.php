<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $table = "categories";

    protected $fillable = [
        'parent_id',
        'slug',
        'name',
        'thumbnail',
        'order_website_url'
    ];

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => asset("storage/" . $value),
        );
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, "category_id");
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(Bundle::class, "category_id");
    }
}