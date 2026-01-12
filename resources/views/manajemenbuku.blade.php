<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>

<center>
    <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
    <hr width="80%">
</center>

<table width="100%" border="1" cellspacing="0" cellpadding="8">
<tr>

<!-- SIDEBAR -->
<td width="20%" valign="top" align="center">
    <h3>MENU</h3><hr>
    <table width="100%" cellpadding="5">
        <tr><td><button onclick="location.href='/dashboard-admin'" style="width:100%">Home</button></td></tr>
        <tr><td><button onclick="location.href='/edit-profil-admin'" style="width:100%">Edit Profil</button></td></tr>
        <tr><td><button onclick="location.href='/lupa-sandi'" style="width:100%">Lupa Sandi</button></td></tr>
        <tr><td><button onclick="location.href='/peminjaman'" style="width:100%">Peminjaman</button></td></tr>
        <tr><td><button onclick="location.href='/listbuku'" style="width:100%">List Buku</button></td></tr>
        <tr><td><button onclick="location.href='/pengembalian'" style="width:100%">Pengembalian</button></td></tr>
        <tr><td><button onclick="location.href='/biayadenda'" style="width:100%">Biaya Denda</button></td></tr>
        <tr><td><button onclick="location.href='/manajemenbuku'" style="width:100%">Manajemen Buku</button></td></tr>
    </table>

    <br>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit" style="width:100%">Logout</button>
    </form>
</td>

<!-- KONTEN -->
<td width="80%" valign="top">
<h3>Dashboard Admin</h3>
<p>Selamat datang, <b>{{ session('username') }}</b></p>
<hr>

<!-- DATA PEMINJAMAN -->
<h4>Data Peminjaman</h4>
<table border="1" width="100%" cellpadding="6">
<tr align="center">
    <th>ID</th><th>NIS</th><th>Nama</th><th>Nama Buku</th>
    <th>Tgl Pinjam</th><th>Tgl Kembali</th>
</tr>
@forelse ($peminjaman as $no => $p)
<tr align="center">
    <td>{{ $no+1 }}</td>
    <td>{{ $p->nis }}</td>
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

<!-- DATA BUKU -->
<h4>Data Buku</h4>
<table border="1" width="100%" cellpadding="6">
<tr align="center">
    <th>ID</th><th>Judul Buku</th><th>Penerbit</th><th>Jenis Buku</th>
</tr>
@forelse ($buku as $no => $b)
<tr align="center">
    <td>{{ $no+1 }}</td>
    <td>{{ $b->judul_buku }}</td>
    <td>{{ $b->penerbit }}</td>
    <td>{{ $b->jenis_buku }}</td>
</tr>
@empty
<tr><td colspan="4" align="center">Belum ada data</td></tr>
@endforelse
</table>

<br>

<!-- DATA PENGEMBALIAN -->
<h4>Data Pengembalian</h4>
<table border="1" width="100%" cellpadding="6">
<tr align="center">
    <th>ID</th><th>Nama</th><th>NIS</th><th>Nama Buku</th>
    <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
</tr>
@forelse ($pengembalian as $no => $k)
<tr align="center">
    <td>{{ $no+1 }}</td>
    <td>{{ $k->nama }}</td>
    <td>{{ $k->nis }}</td>
    <td>{{ $k->nama_buku }}</td>
    <td>{{ $k->tanggal_peminjaman }}</td>
    <td>{{ $k->tanggal_pengembalian }}</td>
    <td>{{ $k->status }}</td>
</tr>
@empty
<tr><td colspan="7" align="center">Belum ada data</td></tr>
@endforelse
</table>

<br>

<!-- DATA DENDA -->
<h4>Data Denda</h4>
<table border="1" width="100%" cellspacing="0" cellpadding="6">
    <tr align="center">
        <th>ID</th>
        <th>Biaya Denda</th>
    </tr>

    @if($denda)
    <tr align="center">
        <td>1</td>
        <td>Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}</td>
    </tr>
    @else
    <tr align="center">
        <td colspan="2">Belum ada data</td>
    </tr>
    @endif
</table>


<center>
<hr width="60%">
<p>© 2025 Perpustakaan SMK N 1 Enrekang</p>
</center>

</body>
</html>
