<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian Buku</title>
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
            <h3>MENU</h3>
            <hr>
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

            <table width="100%" cellpadding="5">
                <tr>
                    <td>
                        <h3>Data Pengembalian Buku</h3>
                    </td>
                    <td align="right">
                        <button onclick="location.href='/tambahpengembalian'">
                            + Tambahkan Pengembalian
                        </button>
                    </td>
                </tr>
            </table>

            <hr>

            <table border="1" width="100%" cellspacing="0" cellpadding="8">
                <tr align="center">
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Nama Buku</th>
                    <th>Tgl Peminjaman</th>
                    <th>Tgl Pengembalian</th>
                    <th>Total Denda</th>
                    <th>Aksi</th>
                </tr>

                @forelse ($pengembalian as $index => $p)
                <tr align="center">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->nis }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nama_buku }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                    <td>
                        <button onclick="location.href='/pengembalian/{{ $p->id }}/edit'">Edit</button>

                        <form action="/pengembalian/{{ $p->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" align="center"><b>Belum ada data pengembalian</b></td>
                </tr>
                @endforelse

            </table>

        </td>
    </tr>
</table>

<br>
<center>
    <hr width="60%">
    <p>© 2025 Perpustakaan SMK N 1 Enrekang</p>
</center>

</body>
</html>
