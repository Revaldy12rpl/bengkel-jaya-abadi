<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManageDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_discount_id',
        'product_id',
        'nama',
        'jenis_diskon',
        'jumlah_diskon',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'jumlah_diskon' => 'integer',
        'tanggal' => 'date',
    ];

    public function masterDiscount(): BelongsTo
    {
        return $this->belongsTo(MasterDiscount::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

}