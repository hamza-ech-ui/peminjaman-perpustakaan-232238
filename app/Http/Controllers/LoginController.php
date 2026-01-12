<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function tampillogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required',
        ]);

        $user = LoginModel::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau Password salah')->withInput();
        }

        // Normalisasi Role
        $roleInput = strtolower(trim($request->role));
        $roleDB    = strtolower(trim($user->role));
        if ($roleDB == 'siswa/siswi') $roleDB = 'siswa';
        if ($roleInput == 'siswa/siswi') $roleInput = 'siswa';

        if ($roleInput !== $roleDB) {
            return back()->with('error', 'Kategori akun tidak sesuai')->withInput();
        }

        session([
            'login'    => true,
            'user_id'  => $user->id,
            'username' => $user->username,
            'role'     => $roleDB
        ]);
        // 🔥 PENTING: SIMPAN SISWA_ID
        if ($roleDB === 'siswa') {
            session([
                'siswa_id' => $user->id
            ]);
        }

        return match ($roleDB) {
            'admin'           => redirect('/dashboard-admin'),
            'siswa'           => redirect('/dashboard-siswa'),
            'kepala sekolah'  => redirect('/dashboard-kepalasekolah'),
            default           => redirect('/login'),
        };
    }

    // --- FITUR LUPA SANDI (TAMBAHKAN INI) ---
    public function tampilLupaSandi()
    {
        return view('lupa-sandi'); // Pastikan file resources/views/lupa_sandi.blade.php ada
    }

    public function prosesLupaSandi(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email'    => 'required|email', // Pastikan kolom email ada di database
        ]);

        $user = LoginModel::where('username', $request->username)
                          ->where('email', $request->email)
                          ->first();

        if ($user) {
            $user->password = Hash::make('12345'); // Reset ke sandi default
            $user->save();
            return redirect('/login')->with('success', 'Sandi berhasil direset ke: 12345');
        }

        return back()->with('error', 'Username atau Email tidak ditemukan!')->withInput();
    }

    // --- FITUR LOGOUT ---
    public function logout()
    {
        session()->flush(); 
        return redirect('/login')->with('success', 'Berhasil logout');
    }
}