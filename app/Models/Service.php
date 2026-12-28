<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'aktif';
    public const STATUS_INACTIVE = 'nonaktif';

    protected $fillable = [
        'nama_jasa',
        'tarif',
        'deskripsi',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tarif' => 'decimal:2',
    ];

    public function workOrderServices(): HasMany
    {
        return $this->hasMany(WorkOrderService::class);
    }
}
