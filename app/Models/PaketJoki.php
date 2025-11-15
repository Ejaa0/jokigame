<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketJoki extends Model
{
    use HasFactory;

    protected $fillable = [
    'game_id',
    'nama_paket',
    'deskripsi',
    'harga',
    'gambar', // <- tambahkan ini
];


    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
