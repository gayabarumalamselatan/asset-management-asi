<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assets extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'manufaktur',
        'type',
        'image',
        'department',
        'purchase_date',
        'serial_number',
        'status',
    ];
}
