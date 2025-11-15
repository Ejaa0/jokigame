<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';

    protected $fillable = [
        'nama_game',
        'jenis_rank',
        'harga_per_bintang',
        'icon',
    ];

    // Relasi ke Orders (1 game bisa punya banyak order)
    public function orders()
    {
        return $this->hasMany(Order::class, 'game_id');
    }

    // ✅ Tambahkan relasi ke Paket Joki
    public function paketJokis()
    {
        return $this->hasMany(PaketJoki::class, 'game_id');
    }
}
