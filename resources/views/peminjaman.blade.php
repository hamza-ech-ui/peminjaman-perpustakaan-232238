<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman Buku</title>
</head>
<body>

<center>
    <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
    <hr width="80%">
</center>

<table width="100%" border="1" cellspacing="0" cellpadding="8">
    <tr>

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

        <td width="80%" valign="top">
            <table width="100%" cellpadding="5">
                <tr>
                    <td>
                        <h3>Data Peminjaman Buku</h3>
                    </td>
                    <td align="right">
                        <button onclick="location.href='/tambahpeminjaman'">
                            + Tambahkan Peminjaman
                        </button>
                    </td>
                </tr>
            </table>

            <hr>

            <table border="1" width="100%" cellspacing="0" cellpadding="8">
                <tr align="center">
                    <th>ID </th> 
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Nama Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                @forelse ($peminjaman as $p)
                <tr align="center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nis }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nama_buku ?? '-' }}</td>
                    <td>{{ $p->tanggal_peminjaman }}</td>
                    <td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
                    <td>{{ $p->status ?? 'Dipinjam' }}</td>
                    <td>
                        <button onclick="location.href='/peminjaman/{{ $p->id }}/edit'">Edit</button>

                        <form action="/peminjaman/{{ $p->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" align="center">
                        <b>Belum ada data peminjaman</b>
                    </td>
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