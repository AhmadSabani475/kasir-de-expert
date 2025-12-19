<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = []; // Agar semua kolom bisa diisi

    // Relasi ke tabel Detail Transaksi
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Relasi ke tabel User (Kasir) -> INI YANG TADI KURANG
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
