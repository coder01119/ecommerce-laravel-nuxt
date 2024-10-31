<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageItem extends Model
{
    use HasFactory;

    protected $fillable = [
        "order_id",
        "quantity",
        "name",
        "count_scanned"
    ];

    protected $with = [
        'packageable'
    ];

    public function packageable()
    {
        return $this->morphTo();
    }
}