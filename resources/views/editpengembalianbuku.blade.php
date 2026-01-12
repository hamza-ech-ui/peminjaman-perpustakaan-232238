<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengembalian Buku</title>
</head>
<body>

<center>
    <h2>Edit Pengembalian Buku</h2>

    <form action="{{ url('/pengembalian/update/'.$pengembalian->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- karena ini update -->

        <table border="0" cellspacing="8" cellpadding="5">
            <!-- NIS -->
            <tr>
                <td><label for="nis">NIS</label></td>
                <td>
                    <select name="nis" id="nis" required>
                        @foreach ($peminjaman as $p)
                            <option 
                                value="{{ $p->nis }}" 
                                data-nama="{{ $p->nama }}"
                                data-buku="{{ $p->nama_buku }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('Y-m-d') }}"
                                {{ $pengembalian->nis == $p->nis ? 'selected' : '' }}
                            >
                                {{ $p->nis }} - {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>

            <!-- Nama -->
            <tr>
                <td><label for="nama">Nama</label></td>
                <td><input type="text" name="nama" id="nama" value="{{ $pengembalian->nama }}" readonly required></td>
            </tr>

            <!-- Nama Buku -->
            <tr>
                <td><label for="buku">Nama Buku</label></td>
                <td><input type="text" name="nama_buku" id="buku" value="{{ $pengembalian->nama_buku }}" readonly required></td>
            </tr>

            <!-- Tanggal Peminjaman -->
            <tr>
                <td><label for="tgl_pinjam">Tgl Peminjaman</label></td>
                <td><input type="date" name="tanggal_peminjaman" id="tgl_pinjam" value="{{ $pengembalian->tanggal_peminjaman }}" readonly required></td>
            </tr>

            <!-- Tanggal Pengembalian -->
            <tr>
                <td><label for="tgl_kembali">Tgl Pengembalian</label></td>
                <td><input type="date" name="tanggal_pengembalian" id="tgl_kembali" value="{{ $pengembalian->tanggal_pengembalian }}" required></td>
            </tr>

            <!-- Status -->
            <tr>
                <td><label for="status">Status</label></td>
                <td>
                    <select name="status" id="status" required>
                        <option value="Lunas" {{ $pengembalian->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ $pengembalian->status == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                </td>
            </tr>

            <!-- Denda -->
            <tr>
                <td><label for="denda">Total Denda</label></td>
                <td><input type="number" name="denda" id="denda" value="{{ $pengembalian->denda }}" min="0" required></td>
            </tr>

            <!-- Tombol -->
            <tr>
                <td colspan="2" align="center">
                    <button type="submit">Simpan</button>
                    <a href="{{ url('/pengembalian') }}"><button type="button">Kembali</button></a>
                </td>
            </tr>
        </table>
    </form>
</center>

<script>
    const nisSelect = document.getElementById('nis');
    const namaInput = document.getElementById('nama');
    const bukuInput = document.getElementById('buku');
    const tglPinjamInput = document.getElementById('tgl_pinjam');

    nisSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        if (!opt.value) {
            namaInput.value = '';
            bukuInput.value = '';
            tglPinjamInput.value = '';
            return;
        }

        namaInput.value = opt.dataset.nama;
        bukuInput.value = opt.dataset.buku;
        tglPinjamInput.value = opt.dataset.tglpinjam;
    });
</script>

</body>
</html>
