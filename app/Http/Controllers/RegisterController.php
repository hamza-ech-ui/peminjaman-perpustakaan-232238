<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

   public function store(Request $request)
{
    // HAPUS bagian 'nama_user' dari validasi
    $request->validate([
        'username'  => 'required|unique:data_user,username',
        'password'  => 'required', 
        'role'      => 'required'
    ], [
        'username.required'  => 'Username wajib diisi',
        'username.unique'    => 'Username sudah terdaftar',
        'password.required'  => 'Password wajib diisi',
        'role.required'      => 'Role wajib dipilih'
    ]);

    // Simpan ke database
    \App\Models\LoginModel::create([
        'nama_user' => $request->username, // Kita isi nama_user dengan username saja agar database tidak error
        'username'  => $request->username,
        'password'  => bcrypt($request->password),
        'role'      => $request->role
    ]);

    return redirect()->route('login')->with('success', 'Registrasi berhasil!');
}
}