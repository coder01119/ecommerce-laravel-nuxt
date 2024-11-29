<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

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
        "date_end",
        'category_id',
        'quote_number',
        'is_published',
        'origin'
    ];

    protected $with = [
        "products",
        'category',
        'coupons',
        'bundles'
    ];

    /**
     * Interact with the user's first name.
     */
    protected function dateStart(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => (new Carbon($value))->format('y-m-d'),
        );
    }

    /**
     * Interact with the user's first name.
     */
    protected function dateEnd(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => (new Carbon($value))->format('y-m-d'),
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quote) {
            $quote->generateToken();
        });

        static::updating(function ($quote) {
            if (is_null($quote->token)) {
                $quote->generateToken();
            }
        });
    }

    public function generateToken()
    {
        $this->token = Str::random(60);
    }

    public function products(): HasMany
    {
        return $this->hasMany(QuoteProductItem::class, "quote_id");
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, "category_id");
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, "quote_coupons");
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(QuoteBundle::class, "quote_id");
    }
}