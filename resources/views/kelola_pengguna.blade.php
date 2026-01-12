<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengguna</title>
</head>
<body>

<div style="width: 80%; margin: 30px auto; border: 1px solid #000; padding: 20px; border-radius: 8px;">

    <div style="width: 100%; overflow: hidden; margin-bottom: 20px;">
        <h3 style="float: left;">Kelola Pengguna</h3>
        
        <div style="float: right;">
            <a href="/edit-profil-admin">
                <button type="button">Kembali</button>
            </a>

            <form action="{{ url('/logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div style="margin-bottom: 15px; text-align: left;">
        <a href="/admin/tambah-akun">
            <button type="button">Tambah Akun</button>
        </a>
    </div>

    @if (session('success'))
        <div style="color: green; margin-bottom: 15px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: red; margin-bottom: 15px; text-align: center;">
            {{ session('error') }}
        </div>
    @endif

    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <tr align="center">
            <th>No</th> 
            <th>Nama User</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        @foreach($users as $user)
        <tr align="center">
            <td>{{ $loop->iteration }}</td>

            <td>{{ $user->nama_user }}</td>
            <td>{{ $user->username }}</td>

            <td>{{ str_replace('_', ' ', $user->role) }}</td>

            <td>
                <a href="/admin/edit-akun/{{ $user->id }}" onclick="return confirm('Yakin ingin mengedit akun ini?')">
                    <button type="button">Edit</button>
                </a>

                <form action="/admin/hapus-akun/{{ $user->id }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>