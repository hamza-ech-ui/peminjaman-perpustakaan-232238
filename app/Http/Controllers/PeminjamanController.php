<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // ================= ADMIN =================

    // List peminjaman (ADMIN)
    public function index()
    {
        $peminjaman = Peminjaman::all();
        return view('peminjaman', compact('peminjaman'));
    }

    // Form tambah peminjaman
    public function create()
    {
        $buku = Buku::all();
        return view('tambahpeminjaman', compact('buku'));
    }

    // Simpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'nis'         => 'required',
            'nama'        => 'required',
            'nama_buku'   => 'required',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'nullable|date',
        ]);

        Peminjaman::create([
            'nis'                  => $request->nis,
            'nama'                 => $request->nama,
            'nama_buku'            => $request->nama_buku,
            'tanggal_peminjaman'   => $request->tgl_pinjam,
            'tanggal_pengembalian' => $request->tgl_kembali,
            'status'               => 'Dipinjam',
        ]);

        return redirect('/peminjaman')
            ->with('success', 'Peminjaman berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::all();
        return view('editpeminjamanbuku', compact('peminjaman', 'buku'));
    }

    // Update peminjaman
    public function update(Request $request, $id)
    {
        $request->validate([
            'nis'         => 'required',
            'nama'        => 'required',
            'nama_buku'   => 'required',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'nullable|date',
            'status'      => 'required',
        ]);

        Peminjaman::findOrFail($id)->update([
            'nis'                  => $request->nis,
            'nama'                 => $request->nama,
            'nama_buku'            => $request->nama_buku,
            'tanggal_peminjaman'   => $request->tgl_pinjam,
            'tanggal_pengembalian' => $request->tgl_kembali,
            'status'               => $request->status,
        ]);

        return redirect('/peminjaman')
            ->with('success', 'Data peminjaman berhasil diupdate');
    }

    // Hapus peminjaman
    public function destroy($id)
    {
        Peminjaman::findOrFail($id)->delete();

        return redirect('/peminjaman')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }

    // ================= SISWA =================

    // Riwayat peminjaman siswa
    public function riwayatpeminjaman()
    {
        $riwayat = Peminjaman::all(); // nanti bisa difilter per siswa
        return view('riwayatpeminjaman', compact('riwayat'));
    }
}
