<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterDiscount extends Model
{
    use HasFactory;

    protected $fillable = ['nama_diskon', 'status'];

    public function manageDiscounts(): HasMany
    {
        return $this->hasMany(ManageDiscount::class);
    }
}