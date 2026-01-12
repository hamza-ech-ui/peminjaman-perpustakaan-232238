<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\EditProfilController;
use App\Http\Controllers\LupaSandiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KepalaSekolahController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;






/*
|--------------------------------------------------------------------------
| AKSES PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});
// Login & Register
// Tambahkan ->name('login') di akhir baris pertama
Route::get('/login', [MenuController::class, 'tampilLogin'])->name('login');

Route::post('/login', [LoginController::class, 'tampillogin']);
Route::get('/register', [MenuController::class, 'tampilRegister']);
Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'store']);
// Logout
Route::post('/logout', [LoginController::class, 'logout']);
// Lupa Sandi 
/*
|--------------------------------------------------------------------------
| AKSES TERPROTEKSI (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
    Route::middleware(['ceklogin'])->group(function () {
    Route::middleware(['cekrole:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard-admin', [MenuController::class, 'dashboardAdmin']);
    // Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/tambahpeminjaman', [PeminjamanController::class, 'create']);
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);
    Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit']);
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']);
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy']);
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
 


    // Pengembalian
Route::get('/pengembalian', [PengembalianController::class, 'index']);
Route::get('/tambahpengembalian', [PengembalianController::class, 'tambahPengembalian']);
Route::post('/pengembalian', [PengembalianController::class, 'store']);
Route::get('/pengembalian/{id}/edit', [PengembalianController::class, 'edit']);
Route::delete('/pengembalian/{id}', [PengembalianController::class, 'destroy']);
Route::put('/pengembalian/update/{id}', [PengembalianController::class, 'update']);



    //list buku
Route::get('/listbuku', [BukuController::class, 'index'])
    ->name('listbuku');
    Route::get('/tambahbuku', [MenuController::class, 'tambahbuku']);
    Route::post('/simpanbuku', [BukuController::class, 'store']);
    Route::get('/editbuku', [MenuController::class, 'editbuku']);
    Route::delete('/hapusbuku/{id}', [BukuController::class, 'destroy']);

    // Buku
    Route::get('/editbuku/{id}', [BukuController::class, 'edit']);
    Route::put('/updatebuku/{id}', [BukuController::class, 'update']);

    // Denda (JANGAN DUPLIKASI)
    Route::get('/biayadenda', [DendaController::class, 'index']);
    Route::get('/editdenda', [DendaController::class, 'edit']);
    Route::post('/updatedenda', [DendaController::class, 'update']);

    Route::get('/manajemenbuku', [MenuController::class, 'manajemenBuku']);
    Route::get('/manajemenbuku', [AdminController::class, 'dashboard']);

// Profil Admin
    Route::get('/edit-profil-admin', [EditProfilController::class, 'index']);
    Route::post('/update-profil-admin', [EditProfilController::class, 'update']);
    // Lupa Sandi
    Route::get('/lupa-sandi', [LupaSandiController::class, 'index']);
    Route::post('/lupa-sandi/reset', [LupaSandiController::class, 'reset']);
    //tambah akun
    Route::get('/tambah-akun', [AdminController::class, 'tambahAkun']);
    // Simpan akun baru
    Route::post('/simpan-akun', [AdminController::class, 'simpanAkun']);
    Route::get('/admin/kelola-pengguna', [AdminController::class, 'kelolaPengguna']);
    Route::get('/admin/tambah-akun', [AdminController::class, 'tambahAkun']);
    Route::post('/admin/simpan-akun', [AdminController::class, 'simpanAkun']);
    Route::delete('/admin/hapus-akun/{id}', [AdminController::class, 'hapusAkun']);
    Route::get('/admin/edit-akun/{id}', [AdminController::class, 'editAkun']);
    Route::post('/admin/update-akun/{id}', [AdminController::class, 'updateAkun']);

    
    

    });
    /*
    |--------------------------------------------------------------------------
    | SISWA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['cekrole:siswa'])->group(function () {
        Route::get('/dashboard-siswa', [MenuController::class, 'dashboardSiswa']);
        Route::get('/riwayatpinjaman', [MenuController::class, 'riwayatpeminjaman']);
        Route::get('/daftarbuku', [MenuController::class, 'daftarbuku']);
        Route::get('/edit-profil-siswa', [SiswaController::class, 'editProfil']);
        Route::post('/update-profil-siswa', [SiswaController::class, 'updateProfil']); 
        Route::get('/lupa-sandi-siswa', [LupaSandiController::class, 'indexSiswa']);
        Route::post('/lupa-sandi-siswa/reset', [LupaSandiController::class, 'resetSiswa']);
        Route::get('/daftarbuku', [BukuController::class, 'daftarBukuSiswa']);
Route::get('/riwayatpinjaman', [PeminjamanController::class, 'riwayatpeminjaman']);    });
    /*
    |--------------------------------------------------------------------------
    | KEPALA SEKOLAH
    |--------------------------------------------------------------------------
    */
    Route::middleware(['cekrole:kepala sekolah'])->group(function () {
        Route::get('/dashboard-kepalasekolah', [MenuController::class, 'dashboardKepalaSekolah']);
        Route::get('/edit-profil-kepalasekolah', [KepalaSekolahController::class, 'editProfil']);
        Route::post('/update-profil-kepalasekolah', [KepalaSekolahController::class, 'updateProfil']);
        // Lupa Sandi Kepala Sekolah
        Route::get('/lupa-sandi-kepalasekolah', [LupaSandiController::class, 'indexKepalaSekolah']);
        Route::post('/lupa-sandi-kepalasekolah/reset', [LupaSandiController::class, 'resetKepalaSekolah']);
        Route::get('/dashboard-kepalasekolah', [KepalaSekolahController::class, 'dashboard']);


    });

});
