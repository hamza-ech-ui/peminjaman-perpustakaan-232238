<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN & REGISTER
    |--------------------------------------------------------------------------
    */
    

    public function tampilLogin()
    {
        return view('login');
    }

    public function tampilRegister()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $role = $request->input('role');
        if (!$role) return redirect('/');

        // Hapus session lama
        session()->flush();

        // Normalisasi role
        $role = strtolower(trim($role));
        if (in_array($role, ['kepala', 'kepala sekolah', 'kepalasekolah'])) {
            $role = 'kepala sekolah';
        } elseif ($role !== 'admin') {
            $role = 'siswa';
        }

        // Simpan session login
        session([
            'login' => true,
            'role'  => $role
        ]);

        // Redirect sesuai role
        return match($role) {
            'admin' => redirect('/dashboard-admin'),
            'kepala sekolah' => redirect('/dashboard-kepalasekolah'),
            default => redirect('/dashboard-siswa'),
        };
    }

    public function register(Request $request)
    {
        return redirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | CEK LOGIN & ROLE
    |--------------------------------------------------------------------------
    */

    private function cekLoginRole(array $roles = [])
    {
        if (!session()->exists('login')) return false;

        if (empty($roles)) return true; // cukup login

        return in_array(session('role'), $roles);
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboardAdmin()
    {
        if ($this->cekLoginRole(['admin'])) return view('dashboard-admin');
        return redirect('/');
    }

    public function dashboardSiswa()
    {
        if ($this->cekLoginRole(['siswa'])) return view('dashboard-siswa');
        return redirect('/');
    }

    public function dashboardKepalaSekolah()
    {
        if ($this->cekLoginRole(['kepala sekolah'])) return view('dashboard-kepalasekolah');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN BUKU
    |--------------------------------------------------------------------------
    */

    public function peminjaman()
    {
        if ($this->cekLoginRole(['admin'])) return view('peminjaman');
        return redirect('/');
    }

    public function tambahPeminjaman()
    {
        if ($this->cekLoginRole(['admin'])) return view('tambahpeminjaman');
        return redirect('/');
    }

    public function simpanPeminjaman(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/peminjaman');
        return redirect('/');
    }

    public function editPeminjaman()
    {
        if ($this->cekLoginRole(['admin'])) return view('editpeminjamanbuku');
        return redirect('/');
    }

    public function updatePeminjaman(Request $request, $id)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/peminjaman');
        return redirect('/');
    }

    public function hapusPeminjaman()
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/peminjaman');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | LIST & MANAJEMEN BUKU
    |--------------------------------------------------------------------------
    */

    public function listBuku()
    {
        if ($this->cekLoginRole(['admin'])) return view('listbuku');
        return redirect('/');
    }

    public function tambahBuku()
    {
        if ($this->cekLoginRole(['admin'])) return view('tambahbuku');
        return redirect('/');
    }

    public function simpanBuku(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/listbuku');
        return redirect('/');
    }

    public function editBuku()
    {
        if ($this->cekLoginRole(['admin'])) return view('editpeminjamanbuku');
        return redirect('/');
    }

    public function updateBuku(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/listbuku');
        return redirect('/');
    }

    public function hapusBuku()
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/listbuku');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN BUKU
    |--------------------------------------------------------------------------
    */

    public function pengembalian()
    {
        if ($this->cekLoginRole(['admin'])) return view('pengembalian');
        return redirect('/');
    }

    public function tambahPengembalian()
    {
        if ($this->cekLoginRole(['admin'])) return view('tambahpengembalianbuku');
        return redirect('/');
    }

    public function simpanPengembalian(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/pengembalian');
        return redirect('/');
    }

    public function editPengembalian()
    {
        if ($this->cekLoginRole(['admin'])) return view('editpengembalianbuku');
        return redirect('/');
    }

    public function updatePengembalian(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/pengembalian');
        return redirect('/');
    }

    public function hapusPengembalian()
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/pengembalian');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | DENDA
    |--------------------------------------------------------------------------
    */

    public function biayaDenda()
    {
        if ($this->cekLoginRole(['admin'])) return view('biayadenda');
        return redirect('/');
    }

    public function editDenda()
    {
        if ($this->cekLoginRole(['admin'])) return view('editdenda');
        return redirect('/');
    }

    public function updateDenda(Request $request)
    {
        if ($this->cekLoginRole(['admin'])) return redirect('/biayadenda');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN TAMBAHAN
    |--------------------------------------------------------------------------
    */

    public function manajemenBuku()
    {
        if ($this->cekLoginRole(['admin'])) return view('manajemenbuku');
        return redirect('/');
    }

    public function daftarBuku()
    {
        if ($this->cekLoginRole(['siswa'])) return view('daftarbuku');
        return redirect('/');
    }

    public function riwayatPeminjaman()
    {
        if ($this->cekLoginRole(['siswa'])) return view('riwayatpeminjaman');
        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        session()->flush();       
        return redirect('/');
    }
}
