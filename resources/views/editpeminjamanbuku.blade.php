<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peminjaman Buku</title>
</head>
<body>
    <center><h3>Edit Data Peminjaman</h3></center>
    <hr width="80%">

    <div style="width: 50%; margin: auto; border: 1px solid #ccc; padding: 20px;">
        <form action="/peminjaman/{{ $peminjaman->id }}" method="POST">
            @csrf
            @method('PUT') <table width="100%" cellpadding="8">
                <tr>
                    <td>NIS</td>
                    <td><input type="text" name="nis" value="{{ $peminjaman->nis }}" required></td>
                </tr>
                <tr>
                    <td>Nama Peminjam</td>
                    <td><input type="text" name="nama" value="{{ $peminjaman->nama }}" required></td>
                </tr>
                <tr>
                    <td>Nama Buku</td>
                    <td>
                        <select name="nama_buku" required style="width: 100%;">
                            @foreach($buku as $b)
                                <option value="{{ $b->judul_buku }}" {{ $peminjaman->nama_buku == $b->judul_buku ? 'selected' : '' }}>
                                    {{ $b->judul_buku }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Pinjam</td>
                    <td><input type="date" name="tgl_pinjam" value="{{ $peminjaman->tanggal_peminjaman }}" required></td>
                </tr>
                <tr>
                    <td>Tanggal Kembali</td>
                    <td><input type="date" name="tgl_kembali" value="{{ $peminjaman->tanggal_pengembalian }}"></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status" style="width: 100%;">
                            <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <hr>
                        <button type="submit">Update Data</button>
                        <button type="button" onclick="location.href='/peminjaman'">Batal</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>