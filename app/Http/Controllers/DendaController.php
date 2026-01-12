<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denda;

class DendaController extends Controller
{
    public function index()
    {
        // Ambil 1 data, buat otomatis jika belum ada
        $denda = Denda::firstOrCreate(
            [],
            ['biaya_denda' => 20000]
        );

        return view('biayadenda', compact('denda'));
    }

    public function edit()
    {
        $denda = Denda::firstOrCreate(
            [],
            ['biaya_denda' => 20000]
        );

        return view('editdenda', compact('denda'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'biaya_denda' => 'required|numeric|min:0'
        ]);

        $denda = Denda::firstOrCreate([]);

        $denda->update([
            'biaya_denda' => $request->biaya_denda
        ]);

        return redirect('/biayadenda')
            ->with('success', 'Biaya denda berhasil diubah');
    }
}
