<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttributeValue extends Model
{
    use HasFactory;

    protected $table = "attributes_values";

    protected $fillable = [
        "item_number",
        "attribute_id",
        "value",
    ];

    protected $with = [
        "attribute"
    ];

    public function attribute(): BelongsTo {
        return $this->belongsTo(Attribute::class, "attribute_id");
    }

    public function packageItems()
    {
        return $this->morphMany(PackageItem::class, 'packageable');
    }
}