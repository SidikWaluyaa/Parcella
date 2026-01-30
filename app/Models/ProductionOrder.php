<?php

namespace App\Models;

use App\Enums\ProductionStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProductionOrder extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function uniqueIds()
    {
        return ['uuid'];
    }

    protected $fillable = [
        'uuid',
        'order_number',
        'parcel_id',
        'customer_name',
        'customer_phone',
        'quantity',
        'priority',
        'due_date',
        'status',
        'requested_by',
        'approved_by',
        'started_at',
        'completed_at',
        'qc_passed_at',
        'qc_failed_at',
        'qc_notes',
        'notes',
    ];

    protected $casts = [
        'status' => ProductionStatusEnum::class,
        'priority' => \App\Enums\ProductionPriorityEnum::class,
        'due_date' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'qc_passed_at' => 'datetime',
        'qc_failed_at' => 'datetime',
    ];

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ProductionAssignment::class);
    }

    public function wastes(): HasMany
    {
        return $this->hasMany(ProductionWaste::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ProductionLog::class);
    }

    public function costs(): HasMany
    {
        return $this->hasMany(ProductionCost::class);
    }

    public function totalCost(): float
    {
        return $this->costs()->sum('total_cost');
    }

    public function usedBatches(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(StockBatch::class, 'production_order_batches')
            ->withPivot('quantity_used')
            ->withTimestamps();
    }
}
