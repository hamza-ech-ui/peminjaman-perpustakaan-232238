<!DOCTYPE html>
<html>
<head>
    <title>+ Peminjaman</title>
</head>
<body>

<center>
    <h2>+ Peminjaman</h2>

    <form action="/peminjaman" method="POST">
        @csrf

        <table cellpadding="8">

            <tr>
                <td>NIS</td>
                <td>
                    <input type="text" name="nis" placeholder="Masukkan NIS" required>
                </td>
            </tr>

            <tr>
                <td>Nama</td>
                <td>
                    <input type="text" name="nama" placeholder="Masukkan Nama" required>
                </td>
            </tr>

            <tr>
                <td>Nama Buku</td>
                <td>
                    <select name="nama_buku" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($buku as $item)
                            <option value="{{ $item->judul_buku }}">
                                {{ $item->judul_buku }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>

            <tr>
                <td>Tanggal Peminjaman</td>
                <td>
                    <input type="date" name="tgl_pinjam" required>
                </td>
            </tr>

            <tr>
                <td>Tanggal Pengembalian</td>
                <td>
                    <input type="date" name="tgl_kembali">
                </td>
            </tr>

            <tr>
                <td colspan="2" align="center">
                    <button type="submit">Simpan</button>
                    <button type="reset">Reset</button>
                    <a href="/peminjaman">Kembali</a>
                </td>
            </tr>

        </table>
    </form>
</center>

</body>
</html>
