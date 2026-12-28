<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderEstimate extends Model
{
    use HasFactory;

    public const STATUS_SUBMITTED = 'diajukan';
    public const STATUS_APPROVED = 'disetujui';
    public const STATUS_REJECTED = 'ditolak';

    protected $fillable = [
        'work_order_id',
        'versi',
        'rincian',
        'total_estimasi',
        'status',
        'disetujui_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'versi' => 'integer',
        'rincian' => 'array',
        'total_estimasi' => 'decimal:2',
        'disetujui_at' => 'datetime',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
