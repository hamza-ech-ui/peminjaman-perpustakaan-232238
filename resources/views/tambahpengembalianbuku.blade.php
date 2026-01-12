<!DOCTYPE html>
<html lang="id">
<head>  
    <meta charset="UTF-8">
    <title>Tambah Pengembalian</title>
</head>
<body>

<center>
    <h2>+ Tambah Pengembalian</h2>

    <!-- PAKAI url(), BUKAN route() -->
    <form action="{{ url('/pengembalian') }}" method="POST">
        @csrf

        <table cellpadding="8">

            <!-- NIS -->
            <tr>
                <td>NIS</td>
                <td>
                    <!-- Input text untuk ketik NIS langsung -->
                    <input type="text" id="nis_input" name="nis" placeholder="Masukkan NIS" required list="nis_list">
                    
                    <!-- List untuk autocomplete dropdown -->
                    <datalist id="nis_list">
                        @forelse ($peminjaman as $p)
                            <option value="{{ $p->nis }}" data-nama="{{ $p->nama }}" data-buku="{{ $p->nama_buku }}" data-tglpinjam="{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('Y-m-d') }}">
                                {{ $p->nis }} - {{ $p->nama }}
                            </option>
                        @empty
                            <option value="" disabled>Data peminjaman kosong</option>
                        @endforelse
                    </datalist>
                </td>
            </tr>

            <!-- Nama -->
            <tr>
                <td>Nama</td>
                <td>
                    <input type="text" name="nama" id="nama" readonly required>
                </td>
            </tr>

            <!-- Nama Buku -->
            <tr>
                <td>Nama Buku</td>
                <td>
                    <input type="text" name="nama_buku" id="nama_buku" readonly required>
                </td>
            </tr>

            <!-- Tanggal Peminjaman -->
            <tr>
                <td>Tanggal Peminjaman</td>
                <td>
                    <input type="date" name="tanggal_peminjaman" id="tanggal_peminjaman" readonly required>
                </td>
            </tr>

            <!-- Tanggal Pengembalian -->
            <tr>
                <td>Tanggal Pengembalian</td>
                <td>
                    <input type="date" name="tanggal_pengembalian" required>
                </td>
            </tr>

            <!-- Denda -->
            <tr>
                <td>Denda</td>
                <td>
                    <input type="number" name="denda" value="0" min="0">
                </td>
            </tr>

            <!-- Tombol -->
            <tr>
                <td colspan="2" align="center">
                    <button type="submit">Simpan</button>
                    <a href="{{ url('/pengembalian') }}">Kembali</a>
                </td>
            </tr>

        </table>
    </form>
</center>

<script>
    // Ambil data peminjaman dari backend Laravel
    const peminjamanData = @json($peminjaman);

    const nisInput = document.getElementById('nis_input');
    const namaInput = document.getElementById('nama');
    const bukuInput = document.getElementById('nama_buku');
    const tglPinjamInput = document.getElementById('tanggal_peminjaman');

    // Fungsi untuk update input ketika NIS diisi
    function updateFields(nis) {
        const data = peminjamanData.find(p => p.nis === nis);

        if (data) {
            namaInput.value = data.nama;
            bukuInput.value = data.nama_buku;
            tglPinjamInput.value = new Date(data.tanggal_peminjaman).toISOString().split('T')[0];
        } else {
            namaInput.value = '';
            bukuInput.value = '';
            tglPinjamInput.value = '';
        }
    }

    // Event listener saat mengetik NIS
    nisInput.addEventListener('input', function() {
        updateFields(this.value.trim());
    });

</script>

</body>
</html>
