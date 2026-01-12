<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class data_user_model extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'data_user';

    // Primary key (sesuaikan jika bukan id)
    protected $primaryKey = 'id';

    // Jika primary key auto increment
    public $incrementing = true;

    // Jika tabel TIDAK memakai created_at & updated_at
    public $timestamps = false;

    // Field yang boleh diisi
    protected $fillable = [
        'nama_user',
        'username',
        'password',
        'role',
        'status'
    ];

    // Field yang disembunyikan
    protected $hidden = [
        'password'
    ];
}
