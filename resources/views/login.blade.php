<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
</head>
<body>
    <center>
        <h3>LOGIN</h3>

        @if(session('error'))
            <p><font color="red"><b>{{ session('error') }}</b></font></p>
        @endif

        @if(session('role_error'))
            <p><font color="red"><b>{{ session('role_error') }}</b></font></p>
        @endif

        @if(session('success'))
            <p><font color="green"><b>{{ session('success') }}</b></font></p>
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <p><font color="red">{{ $error }}</font></p>
            @endforeach
        @endif

        <form action="/login" method="POST">
            @csrf
            <table border="0">
                <tr>
                    <td><label>Username</label></td>
                    <td><input type="text" name="username" value="{{ old('username') }}" required></td>
                </tr>

                <tr>
                    <td><label>Password</label></td>
                    <td><input type="password" name="password" id="password" required></td>
                </tr>

                <tr>
                    <td><label>Kategori Akun</label></td>
                    <td>
                        <select name="role" required>
                            <option value="" disabled selected>-- Pilih Akun --</option>
                            <option value="admin">Admin</option>
                            <option value="siswa">Siswa</option>
                            <option value="kepala sekolah">Kepala Sekolah</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <input type="checkbox" id="showPassword" onclick="togglePassword()"> 
                        <label for="showPassword">Tampilkan Password</label>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td><button type="submit">Login</button></td>
                </tr>
            </table>
        </form>

        <br>
        <a href="/register">Buat akun</a>
    </center>

    <script>
        function togglePassword() {
            var passInput = document.getElementById("password");
            if (passInput.type === "password") {
                passInput.type = "text";
            } else {
                passInput.type = "password";
            }
        }
    </script>
</body>
</html>