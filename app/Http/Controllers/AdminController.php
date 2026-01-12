<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Denda;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /* ==========================
       CEK LOGIN & ROLE ADMIN
    ========================== */
    private function cekAdmin()
    {
        if (!session()->has('login')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        if (session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak! Bukan Admin');
        }

        return null;
    }

    /* ==========================
       DASHBOARD ADMIN (FIX FINAL)
    ========================== */
   public function dashboard()
{
    if ($redirect = $this->cekAdmin()) {
        return $redirect;
    }

    $peminjaman = Peminjaman::latest()->get();
    $buku = Buku::latest()->get();
    $pengembalian = Peminjaman::whereNotNull('tanggal_pengembalian')->get();

    // AMBIL DENDA DARI TABEL DENDA
    $denda = Denda::first(); // karena cuma 1 baris

    return view('manajemenbuku', compact(
        'peminjaman',
        'buku',
        'pengembalian',
        'denda'
    ));
}


    /* ==========================
       KELOLA PENGGUNA
    ========================== */
    public function kelolaPengguna()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $users = LoginModel::all();
        return view('kelola_pengguna', compact('users'));
    }

    public function tambahAkun()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        return view('tambah_akun');
    }

    public function simpanAkun(Request $request)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required|unique:data_user,username',
            'password'  => 'required|min:6',
            'role'      => 'required'
        ]);

        LoginModel::create([
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'role'      => strtolower($request->role)
        ]);

        return redirect('/admin/kelola-pengguna')
            ->with('success', 'Akun berhasil ditambahkan!');
    }

    /* ==========================
       EDIT AKUN
    ========================== */
    public function editAkun($id)
    {
        $user = LoginModel::findOrFail($id);
        return view('edit_akun', compact('user'));
    }

    public function updateAkun(Request $request, $id)
    {
        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required|unique:data_user,username,' . $id,
            'role'      => 'required'
        ]);

        $user = LoginModel::findOrFail($id);
        $user->nama_user = $request->nama_user;
        $user->username = $request->username;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->role = strtolower($request->role);
        $user->save();

        return redirect('/admin/kelola-pengguna')
            ->with('success', 'Akun berhasil diperbarui!');
    }

    /* ==========================
       HAPUS AKUN
    ========================== */
    public function hapusAkun($id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $user = LoginModel::find($id);

        if (!$user) {
            return back()->with('error', 'Akun tidak ditemukan');
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus!');
    }
}
