<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Denda;
use Illuminate\Support\Facades\Hash;

class KepalaSekolahController extends Controller
{
    /* ==========================
       DASHBOARD KEPALA SEKOLAH
    ========================== */
    public function dashboard()
    {
        // DATA PEMINJAMAN
        $peminjaman = Peminjaman::latest()->get();

        // DATA BUKU
        $buku = Buku::latest()->get();

        // DATA PENGEMBALIAN (status dikembalikan)
        $pengembalian = Peminjaman::where('status', 'dikembalikan')->get();

        // DATA DENDA (Gunakan get() jika banyak, atau pastikan data denda ada)
        $denda = Denda::first();

        // PERBAIKAN: Menghapus titik di depan nama view agar file terbaca dengan benar
        return view('dashboard-kepalasekolah', compact(
            'peminjaman',
            'buku',
            'pengembalian',
            'denda'
        ));
    }

    /* ==========================
       EDIT PROFIL KEPALA SEKOLAH
    ========================== */
    public function editProfil()
    {
        $user = LoginModel::find(session('user_id'));

        if (!$user) {
            return redirect('/login');
        }

        return view('edit-profil-kepalasekolah', [
            'user' => $user,
            'password_hash' => $user->password
        ]);
    }

    public function updateProfil(Request $request)
    {
        // PERBAIKAN: Memastikan password bersifat nullable tanpa batasan min:6
        $request->validate([
            'username' => 'required',
            'password' => 'nullable' 
        ]);

        $user = LoginModel::find(session('user_id'));

        $user->username = $request->username;

        if ($request->password) {
            // HASH BARU
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/edit-profil-kepalasekolah')
            ->with('success', 'Password berhasil di-hash & disimpan');
    }
}