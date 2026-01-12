<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    // ===============================
    // TAMPILKAN DATA PENGEMBALIAN
    // ===============================
    public function index()
    {
        $pengembalian = Pengembalian::all();
        return view('pengembalian', compact('pengembalian'));
    }

    // ===============================
    // FORM TAMBAH PENGEMBALIAN
    // ===============================
    public function tambahPengembalian()
    {
        $peminjaman = Peminjaman::all();
        return view('tambahpengembalianbuku', compact('peminjaman'));
    }

    // ===============================
    // SIMPAN DATA PENGEMBALIAN
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'nama_buku' => 'required',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date',
            'denda' => 'nullable|numeric|min:0'
        ]);

        Pengembalian::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'nama_buku' => $request->nama_buku,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status' => 'Kembali',
            'denda' => $request->denda ?? 0
        ]);

        return redirect('/pengembalian')
            ->with('success', 'Data pengembalian berhasil ditambahkan');
    }

    // ===============================
    // FORM EDIT PENGEMBALIAN
    // ===============================
    public function edit($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman = Peminjaman::all(); // perlu data peminjaman untuk dropdown NIS
        return view('editpengembalianbuku', compact('pengembalian', 'peminjaman'));
    }

    // ===============================
    // UPDATE DATA PENGEMBALIAN
    // ===============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'denda' => 'required|numeric|min:0'
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->tanggal_pengembalian = $request->tanggal_pengembalian;
        $pengembalian->denda = $request->denda;
        $pengembalian->save();

        return redirect('/pengembalian')
            ->with('success', 'Data pengembalian berhasil diubah');
    }

    // ===============================
    // HAPUS DATA PENGEMBALIAN
    // ===============================
    public function destroy($id)
    {
        Pengembalian::findOrFail($id)->delete();

        return redirect('/pengembalian')
            ->with('success', 'Data pengembalian berhasil dihapus');
    }
}
