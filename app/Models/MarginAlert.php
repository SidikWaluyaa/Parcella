<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarginAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'parcel_id',
        'current_margin',
        'threshold_margin',
        'status',
        'message',
    ];

    public function parcel()
    {
        return $this->belongsTo(Parcel::class, 'parcel_id', 'uuid');
    }
}
