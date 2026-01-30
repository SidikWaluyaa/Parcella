<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Parcel extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function uniqueIds()
    {
        return ['uuid'];
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $fillable = [
        'uuid',
        'code',
        'name',
        'description',
        'selling_price',
        'estimated_cost',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function parcelItems(): HasMany
    {
        return $this->hasMany(ParcelItem::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'parcel_items')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
