<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'denomination_id',
        'value',
        'quantity',
    ];
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function denomination()
    {
        return $this->belongsTo(Denomination::class);
    }
}
