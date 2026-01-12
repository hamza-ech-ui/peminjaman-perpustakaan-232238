<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataUser;
use Illuminate\Support\Facades\Hash;

class LupaSandiController extends Controller
{
    // ===============================
    // LUPA SANDI UMUM (TETAP)
    // ===============================

    // ===============================
// LUPA SANDI UMUM / ADMIN
// ===============================
public function index()
{
    // Mengambil satu data user yang sedang login
    $user = DataUser::where('username', session('username'))->first();

    if (!$user) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
    }

    // Kirim variabel $user (tunggal), bukan $users (banyak)
    return view('lupa-sandi', compact('user'));
}

    public function reset(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib dipilih',
            'password.required' => 'Password baru wajib diisi',
        ]);

        $user = DataUser::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')
            ->with('success', 'Password berhasil diubah. Silakan login.');
    }

    // ===============================
    // LUPA SANDI SISWA (AMAN)
    // ===============================
    public function indexSiswa()
    {
        $user = DataUser::where('username', session('username'))
                        ->where('role', 'siswa')
                        ->first();

        if (!$user) {
            abort(403, 'Akses ditolak');
        }

        return view('lupasandi_siswa', compact('user'));
    }

    public function resetSiswa(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ], [
            'password.required' => 'Password baru wajib diisi',
        ]);

        $user = DataUser::where('username', session('username'))
                        ->where('role', 'siswa')
                        ->first();

        if (!$user) {
            return back()->with('error', 'Data siswa tidak ditemukan');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/dashboard-siswa')
            ->with('success', 'Password berhasil diubah');

    }
    // ===============================
    // LUPA SANDI KEPALA SEKOLAH
    // ===============================
 
    public function indexKepalaSekolah()
{
    $user = DataUser::where('username', session('username'))
                    ->where('role', 'kepala sekolah') // Pakai spasi sesuai database Anda
                    ->first();

    if (!$user) {
        abort(403, 'AKSES DITOLAK: ANDA BUKAN KEPALA SEKOLAH');
    }

    // Nama di sini harus sesuai dengan nama file: lupasandi_kepalasekolah.blade.php
    return view('lupa-sandi-kepalasekolah', compact('user'));
}

    public function resetKepalaSekolah(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ], [
            'password.required' => 'Password baru wajib diisi',
        ]);

        $user = DataUser::where('username', session('username'))
                        ->where('role', 'kepala sekolah') // Menggunakan spasi sesuai database
                        ->first();

        if (!$user) {
            return back()->with('error', 'Data Kepala Sekolah tidak ditemukan');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/dashboard-kepalasekolah')
            ->with('success', 'Password berhasil diubah');
    }
}