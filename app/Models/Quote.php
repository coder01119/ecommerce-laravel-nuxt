<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    use HasFactory;

    protected $table = "quotes";

    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        "last_name",
        "email",
        "phone",
        "zipcode",
        "house_number",
        "date_start",
        "date_end"
    ];

    protected $with = [
        "products",
    ];

    public function products(): HasMany
    {
        return $this->hasMany(QuoteProductItem::class, "quote_id");
    }
}