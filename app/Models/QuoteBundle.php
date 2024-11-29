<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteBundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_id',
        'bundle_id',
        'quantity'
    ];

    protected $with = [
        'bundle',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class, "quote_id");
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Bundle::class, "bundle_id");
    }
}