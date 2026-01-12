<?php

namespace App\Models; // namespace harus sesuai folder

use Illuminate\Database\Eloquent\Model;

class DataUser extends Model
{
    protected $table = 'data_user'; // nama tabel
    protected $fillable = ['nama_user', 'username', 'email', 'password', 'role'];
    public $timestamps = true;
}
