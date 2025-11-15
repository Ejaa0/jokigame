<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'metode',
        'jumlah',
        'status',
        'bukti_transfer',
        'tanggal_bayar',
    ];

    // Relasi ke Order (banyak payment dimiliki satu order)
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
