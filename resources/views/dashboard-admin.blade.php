<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>

<center>
    <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
    <hr width="80%">
</center>

<table width="100%" border="1" cellspacing="0" cellpadding="8">
    <tr>

        <!-- MENU KIRI -->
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

        <!-- KONTEN UTAMA -->
        <td valign="top">
            <center>
                @if(session('success'))
                    <p><b>{{ session('success') }}</b></p>
                @endif

                <h3>Selamat Datang</h3>
                <p><b>{{ session('username') }}</b></p>
                <p>Sistem Digital Perpustakaan</p>

                <hr width="60%">

                <table border="1" cellpadding="15" cellspacing="0">
                    <tr>
                        <td><button onclick="location.href='/peminjaman'">Peminjaman</button></td>
                        <td><button onclick="location.href='/listbuku'">List Buku</button></td>
                    </tr>
                    <tr>
                        <td><button onclick="location.href='/pengembalian'">Pengembalian</button></td>
                        <td><button onclick="location.href='/biayadenda'">Biaya Denda</button></td>
                    </tr>
                </table>

                <br><br>
                <hr width="60%">
                <p>© 2025 Perpustakaan SMK N 1 Enrekang</p>
            </center>
        </td>

    </tr>
</table>

</body>
</html>
