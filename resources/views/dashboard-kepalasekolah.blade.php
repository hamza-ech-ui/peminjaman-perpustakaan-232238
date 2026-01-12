<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah</title>
</head>
<body>

<table width="100%" cellpadding="5">
    <tr>
        <td>
            <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
            <p>Selamat Datang, <b>Kepala Sekolah</b></p>
        </td>

        <td align="right" valign="top">
            <a href="/lupa-sandi-kepalasekolah">
                <button type="button">Lupa Sandi</button>
            </a>

            <a href="/edit-profil-kepalasekolah">
                <button type="button">Edit Profil</button>
            </a>

            <form action="/logout" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </td>
    </tr>
</table>

<hr width="100%">

<h3>Data Peminjaman</h3>
<table border="1" width="100%" cellpadding="6">
    <tr align="center">
        <th>ID</th> <th>NIS</th>
        <th>Nama</th>
        <th>Nama Buku</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
    </tr>
    @forelse ($peminjaman as $no => $p)
    <tr align="center">
        <td>{{ $loop->iteration }}</td> <td>{{ $p->nis }}</td>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->nama_buku }}</td>
        <td>{{ $p->tanggal_peminjaman }}</td>
        <td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
    </tr>
    @empty
    <tr><td colspan="6" align="center">Belum ada data</td></tr>
    @endforelse
</table>

<br>

<h3>Data List Buku</h3>
<table border="1" width="100%" cellpadding="6">
    <tr align="center">
        <th>ID</th> <th>Judul Buku</th>
        <th>Penerbit</th>
        <th>Jenis Buku</th>
    </tr>
    @forelse ($buku as $no => $b)
    <tr align="center">
        <td>{{ $loop->iteration }}</td> <td>{{ $b->judul_buku }}</td>
        <td>{{ $b->penerbit }}</td>
        <td>{{ $b->jenis_buku }}</td>
    </tr>
    @empty
    <tr><td colspan="4" align="center">Belum ada data</td></tr>
    @endforelse
</table>

<br>

<h3>Data Pengembalian</h3>
<table border="1" width="100%" cellpadding="6">
    <tr align="center">
        <th>ID</th> <th>NIS</th>
        <th>Nama</th>
        <th>Nama Buku</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Denda</th>
        <th>Status</th>
    </tr>
    @forelse ($pengembalian as $no => $k)
    <tr align="center">
        <td>{{ $loop->iteration }}</td> <td>{{ $k->nis }}</td>
        <td>{{ $k->nama }}</td>
        <td>{{ $k->nama_buku }}</td>
        <td>{{ $k->tanggal_peminjaman }}</td>
        <td>{{ $k->tanggal_pengembalian }}</td>
        <td>
            @if($denda)
                Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}
            @else
                Rp 0
            @endif
        </td>
        <td>{{ $k->status }}</td>
    </tr>
    @empty
    <tr><td colspan="8" align="center">Belum ada data</td></tr>
    @endforelse
</table>

<br>

<h3>Data Denda</h3>
<table border="1" width="40%" cellpadding="6">
    <tr align="center">
        <th>ID</th> <th>Biaya Denda</th>
    </tr>
    @if($denda)
    <tr align="center">
        <td>1</td> <td>Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}</td>
    </tr>
    @else
    <tr><td colspan="2" align="center">Belum ada data</td></tr>
    @endif
</table>

<br><br>

<center>
    <hr width="60%">
    <p>© 2025 Perpustakaan SMK N 1 Enrekang</p>
</center>

</body>
</html>