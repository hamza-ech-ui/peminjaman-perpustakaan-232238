<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - Perpustakaan</title>
</head>
<body>

<table border="1" width="100%" cellspacing="0" cellpadding="10">

    <!-- HEADER (TIDAK DIUBAH) -->
    <tr>
        <td width="65%">
            <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
        </td>
        <td width="30%" align="right">
            <table cellpadding="2" cellspacing="0" align="right">
                <tr>
                    <td>
                        <a href="/dashboard-siswa">
                            <button style="width:100px">Home</button>
                        </a>
                    </td>
                    <td>
                        <a href="/daftarbuku">
                            <button style="width:100px">List Buku</button>
                        </a>
                    </td>
                    <td>
                        <a href="/riwayatpinjaman">
                            <button style="width:100px">Riwayat</button>
                        </a>
                    </td>
                    <td>
                        <a href="/edit-profil-siswa">
                            <button style="width:100px">Edit Profil</button>
                        </a>
                    </td>
                    <td>
                        <a href="/lupa-sandi-siswa">
                            <button style="width:100px">Lupa Sandi</button>
                        </a>
                    </td>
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

    <!-- JUDUL -->
    <tr>
        <td colspan="2" align="center">
            <h3>Koleksi Buku Perpustakaan</h3>
        </td>
    </tr>

    <!-- DAFTAR BUKU (DINAMIS) -->
    <tr>
        <td colspan="2">
            <table border="1" width="100%" cellspacing="0" cellpadding="10">
                @forelse ($buku->chunk(3) as $row)
                    <tr align="center">
                        @foreach ($row as $item)
                            <td>
                                <b>{{ $item->judul_buku }}</b><br>
                                <hr>
                                Penerbit: {{ $item->penerbit }}<br>
                                Jenis: {{ $item->jenis_buku }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" align="center">
                            <i>Data buku belum tersedia</i>
                        </td>
                    </tr>
                @endforelse
            </table>
        </td>
    </tr>

</table>

</body>
</html>
