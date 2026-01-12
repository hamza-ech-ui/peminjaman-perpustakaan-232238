<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Perpustakaan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { margin-top: 20px; border-spacing: 10px; }
        .error { color: red; font-size: 12px; background: #fee; padding: 10px; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <center>
        <h3>Registrasi Akun</h3>

        @if($errors->any())
            <div class="error">
                <ul style="text-align: left; margin: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf 
            <table>

                <tr>
                    <td><label>Username</label></td>
                    <td><input type="text" name="username" value="{{ old('username') }}" required></td>
                </tr>
                <tr>
                    <td><label>Password</label></td>
                    <td><input type="password" name="password" required></td>
                </tr>
                <tr>
                    <td><label>Kategori Akun</label></td>
                    <td>
                        <select name="role" required>
                            <option value="" disabled selected>-- Pilih Akun --</option>
                            <option value="admin">Admin</option>
                            <option value="siswa">Siswa/Siswi</option>
                            <option value="kepala sekolah">Kepala Sekolah</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="submit" style="cursor:pointer;">Buat Akun</button></td>
                </tr>
            </table>
        </form>
        
        <br>
        <p>Sudah Punya Akun? <a href="{{ route('login') }}">Login Disini</a></p>
    </center>
</body>
</html>