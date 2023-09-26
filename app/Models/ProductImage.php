<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $table = "product_images";

    protected $fillable = [
        'product_id',
        'path'
    ];

    protected function path(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => asset("storage/" . $value),
        );
    }
}
