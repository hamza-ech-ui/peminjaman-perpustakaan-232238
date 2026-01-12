<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use Illuminate\Support\Facades\Hash;

class EditProfilController extends Controller
{
    public function index()
    {
        $user = LoginModel::find(session('user_id'));

        if (!$user) {
            return redirect('/login')->with('error', 'User tidak ditemukan atau session habis.');
        }

        // Generate hash password baru dari username (contoh)
        $generatedPassword = Hash::make($user->username); 

        return view('editprofiladmin', compact('user', 'generatedPassword'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'nullable',
        ]);

        $user = LoginModel::find(session('user_id'));

        if (!$user) {
            return redirect('/login')->with('error', 'User tidak ditemukan.');
        }

        $user->username = $request->username;

        // Update password jika user mengisi field password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        session(['username' => $user->username]);

        return redirect('/dashboard-admin')->with('success', 'Profil berhasil diperbarui!');
    }
}
