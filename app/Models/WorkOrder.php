<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WorkOrder extends Model
{
    use HasFactory;

    public const STATUS_WAITING = 'menunggu';
    public const STATUS_IN_PROGRESS = 'dikerjakan';
    public const STATUS_COMPLETED = 'selesai';
    public const STATUS_PAID = 'dibayar';
    public const STATUS_CANCELLED = 'dibatalkan';

    protected $fillable = [
        'nomor_wo',
        'vehicle_id',
        'mechanic_id',
        'tanggal_masuk',
        'tanggal_selesai',
        'kilometer',
        'keluhan',
        'status',
        'total_jasa',
        'total_sparepart',
        'total_biaya',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_masuk' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'kilometer' => 'integer',
        'total_jasa' => 'decimal:2',
        'total_sparepart' => 'decimal:2',
        'total_biaya' => 'decimal:2',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(WorkOrderService::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(WorkOrderPart::class);
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(WorkOrderEstimate::class);
    }

    public function latestEstimate(): HasOne
    {
        return $this->hasOne(WorkOrderEstimate::class)->latestOfMany('versi');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(WorkOrderPayment::class);
    }

    // BR-12: WO berstatus dibayar atau dibatalkan terkunci
    public function isEditable(): bool
    {
        return ! in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED]);
    }

    // BR-04: Cek apakah estimasi sudah disetujui
    public function hasApprovedEstimate(): bool
    {
        return $this->estimates()->where('status', 'disetujui')->exists();
    }

    // BR-05: Hitung ulang total biaya otomatis
    public function recalculateTotal(): void
    {
        $jasa = $this->services()->sum('subtotal');
        $part = $this->parts()->sum('subtotal');

        $this->update([
            'total_jasa'      => $jasa,
            'total_sparepart' => $part,
            'total_biaya'     => $jasa + $part,
        ]);
    }
}