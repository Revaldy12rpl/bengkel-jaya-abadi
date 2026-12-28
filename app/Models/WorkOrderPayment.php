<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'tanggal_bayar',
        'metode',
        'total_tagihan',
        'jumlah_bayar',
        'kembalian',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'total_tagihan' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
