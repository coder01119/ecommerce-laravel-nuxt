<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabelStatusesHistory extends Model
{
    use HasFactory;

    protected $table = "label_statuses_history";

    protected $fillable = [
        "label_id",
        "status_id",
    ];
}