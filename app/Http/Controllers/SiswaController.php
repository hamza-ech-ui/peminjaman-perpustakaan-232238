<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel; // PAKAI MODEL LOGIN YANG SAMA
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function editProfil()
    {
        $user = LoginModel::find(session('user_id'));

        if (!$user) {
            return redirect('/login');
        }

        return view('edit-profil-siswa', [
            'siswa' => $user
        ]);
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = LoginModel::find(session('user_id'));

        $user->username = $request->username;

        // HASH ULANG APA PUN ISINYA
        $user->password = Hash::make($request->password);

        $user->save();

        session(['username' => $user->username]);

        return redirect('/edit-profil-siswa')
            ->with('success', 'Profil berhasil diperbarui');
    }
}
