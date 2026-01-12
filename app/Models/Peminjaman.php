<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'nis',
        'nama',
        'nama_buku',                 // ganti nama_buku menjadi buku_id
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status'
    ];

    // Relasi ke buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
