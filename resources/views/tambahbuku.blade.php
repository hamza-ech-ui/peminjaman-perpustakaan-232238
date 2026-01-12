<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku Baru</title>
</head>
<body>

<center>
    <h2>PERPUSTAKAAN</h2>
    <h3>Tambah Buku Baru</h3>

    <form action="/simpanbuku" method="POST">
        @csrf

        <table border="0" cellpadding="8">
            <tr>
                <td align="left">Nama Buku</td>
            </tr>
            <tr>
                <td>
                    <input type="text" name="judul_buku" required>
                </td>
            </tr>

            <tr>
                <td align="left">Penerbit</td>
            </tr>
            <tr>
                <td>
                    <input type="text" name="penerbit" required>
                </td>
            </tr>

            <tr>
                <td align="left">Jenis Buku</td>
            </tr>
            <tr>
                <td>
                    <input type="text" name="jenis_buku" required>
                </td>
            </tr>

            <tr>
                <td align="center">
                    <button type="submit">Simpan</button>
                    <button type="reset">Reset</button>
                    <button type="button" onclick="location.href='/listbuku'">Kembali</button>
                </td>
            </tr>
        </table>
    </form>
</center>

</body>
</html>