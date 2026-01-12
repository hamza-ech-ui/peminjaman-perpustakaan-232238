<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman - Perpustakaan</title>
</head>
<body>

<table border="1" width="100%" cellspacing="0" cellpadding="10">
    <tr>
        <td width="70%">
            <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
        </td>

        <td width="30%" align="right">
            <table cellpadding="2" cellspacing="0" align="right">
                <tr>
                    <td><a href="/dashboard-siswa"><button style="width:100px">Home</button></a></td>
                    <td><a href="/daftarbuku"><button style="width:100px">List Buku</button></a></td>
                    <td><a href="/riwayatpinjaman"><button style="width:100px">Riwayat</button></a></td>
                    <td><a href="/edit-profil-siswa"><button style="width:100px">Edit Profil</button></a></td>
                    <td><a href="/lupa-sandi-siswa"><button style="width:100px">Lupa Sandi</button></a></td>
                    <td>
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" style="width:100px">Logout</button>
                        </form>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <tr>
        <td colspan="2" align="center">
            <h3>Riwayat Peminjaman Buku</h3>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <table border="1" width="100%" cellspacing="0" cellpadding="5">
                <tr align="center">
                    <th>ID</th> <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status</th>
                </tr>

                @forelse ($riwayat as $no => $item)
                <tr align="center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nis }}</td>
                    <td>{{ $item->nama_buku }}</td>
                    <td>{{ $item->tanggal_peminjaman }}</td>
                    <td>{{ $item->tanggal_pengembalian ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" align="center">
                        <i>Belum ada riwayat peminjaman</i>
                    </td>
                </tr>
                @endforelse

            </table>
        </td>
    </tr>
</table>

</body>
</html>