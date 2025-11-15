<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
    'game_id',
    'paket_id',
    'nama_pemesan',
    'email',
    'no_telp',           // tambahkan ini
    'username_game',
    'password_game',
    'rank_awal',
    'rank_tujuan',
    'metode_pembayaran',
    'harga_total',
    'bukti_pembayaran',
    'status',
    'selesai_pada',
];
    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function paket()
    {
        return $this->belongsTo(PaketJoki::class, 'paket_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }
}
