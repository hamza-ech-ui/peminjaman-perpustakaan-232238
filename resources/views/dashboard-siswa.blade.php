<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
</head>
<body>

<table border="1" width="100%" cellpadding="10" cellspacing="0">
    <tr>
        <td width="70%">
            <h2>PERPUSTAKAAN SMK N 1 ENREKANG</h2>
        </td>

        <td width="30%" align="right">
            <table cellpadding="2" cellspacing="0" align="right">
                <tr>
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

    <tr>
        <td colspan="2" align="center">
            <h3>Selamat Datang {{ session('username') }}</h3>
        </td>
    </tr>
</table>

</body>
</html>
