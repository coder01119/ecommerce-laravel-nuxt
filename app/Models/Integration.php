<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'settings',
        'enabled'
    ];

    protected function settings(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => json_decode($value)
        );
    }
}