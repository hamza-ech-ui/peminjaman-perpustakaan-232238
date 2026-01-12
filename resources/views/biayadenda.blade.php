<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Biaya Denda</title>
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
        <tr><td><button onclick="location.href='{{ url('/dashboard-admin') }}'" style="width:100%">Home</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/edit-profil-admin') }}'" style="width:100%">Edit Profil</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/lupa-sandi') }}'" style="width:100%">Lupa Sandi</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/peminjaman') }}'" style="width:100%">Peminjaman</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/listbuku') }}'" style="width:100%">List Buku</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/pengembalian') }}'" style="width:100%">Pengembalian</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/biayadenda') }}'" style="width:100%">Biaya Denda</button></td></tr>
        <tr><td><button onclick="location.href='{{ url('/manajemenbuku') }}'" style="width:100%">Manajemen Buku</button></td></tr>
    </table>

    <br>
    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit" style="width:100%">Logout</button>
    </form>
</td>

<!-- KONTEN -->
<td width="80%" valign="top">

    <h3>Data Biaya Denda</h3>
    <hr>

    <table border="1" width="60%" cellspacing="0" cellpadding="8" align="center">
        <tr align="center">
            <th>ID Denda</th>
            <th>Biaya Denda</th>
        </tr>

        @if(!empty($denda))
            <tr align="center">
                <td>{{ $denda->id }}</td>
                <td>Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}</td>
            </tr>
        @else
            <tr align="center">
                <td colspan="2">Data denda belum tersedia</td>
            </tr>
        @endif
    </table>

    <br>

    <table width="60%" align="center">
        <tr>
            <td align="right">
                <button onclick="location.href='{{ url('/editdenda') }}'">
                    Edit Biaya Denda
                </button>
            </td>
        </tr>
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
