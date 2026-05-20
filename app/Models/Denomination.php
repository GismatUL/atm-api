<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denomination extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_id',
        'value',
        'quantity',
        'is_active',
    ];
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
