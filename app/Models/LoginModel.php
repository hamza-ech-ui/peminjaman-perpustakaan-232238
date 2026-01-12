<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoginModel extends Authenticatable
{
    use HasFactory;

    protected $table = 'data_user'; // Nama tabel di database

    // Pastikan SEMUA kolom ini ada di sini agar Laravel mengizinkan penyimpanan
    protected $fillable = [
        'nama_user',
        'username',
        'password',
        'role',
    ];

    // HARUS TRUE karena di tabel database Anda ada kolom created_at & updated_at
    public $timestamps = true; 
}