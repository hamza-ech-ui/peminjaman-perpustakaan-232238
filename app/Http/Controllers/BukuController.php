<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // ===============================
    // MENAMPILKAN DAFTAR BUKU
    // ===============================
    public function index()
    {
        $buku = Buku::all();
        return view('listbuku', compact('buku'));
    }

    // ===============================
    // SIMPAN BUKU BARU
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penerbit'   => 'required',
            'jenis_buku' => 'required',
        ]);

        Buku::create($request->only([
            'judul_buku',
            'penerbit',
            'jenis_buku'
        ]));

        return redirect()->route('listbuku')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // ===============================
    // FORM EDIT BUKU
    // ===============================
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('editbuku', compact('buku'));
    }

    // ===============================
    // UPDATE BUKU
    // ===============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penerbit'   => 'required',
            'jenis_buku' => 'required',
        ]);

        Buku::findOrFail($id)->update($request->only([
            'judul_buku',
            'penerbit',
            'jenis_buku'
        ]));

        return redirect()->route('listbuku')
            ->with('success', 'Buku berhasil diupdate!');
    }

    // ===============================
    // HAPUS BUKU
    // ===============================
    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();

        return redirect()->route('listbuku')
            ->with('success', 'Buku berhasil dihapus!');
    }

    // ===============================
    // 🔹 KHUSUS SISWA (LIHAT SAJA)
    // ===============================
    public function daftarBukuSiswa()
    {
        $buku = Buku::all();
        return view('daftarbuku', compact('buku'));
    }
}
