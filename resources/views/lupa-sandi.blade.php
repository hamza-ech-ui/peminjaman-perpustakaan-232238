<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
</head>
<body style="margin:0; padding:0;">

    <table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0" style="height: 100vh;">
        <tr>
            <td align="center" valign="middle">
                
                <table border="1" cellpadding="20" cellspacing="0" bgcolor="#f9f9f9" style="border-collapse: collapse; border: 1px solid #ccc;">
                    <tr>
                        <td>
                            <center>
                                <h2>Lupa Password</h2>

                                {{-- Pesan Error/Sukses --}}
                                @if(session('error'))
                                    <p style="color:red;"><b>{{ session('error') }}</b></p>
                                @endif
                                @if(session('success'))
                                    <p style="color:green;"><b>{{ session('success') }}</b></p>
                                @endif

                                <form method="POST" action="{{ url('/lupa-sandi/reset') }}">
                                    @csrf
                                    <table cellpadding="8" border="0">
                                        <tr>
                                            <td align="left">Username</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="text" name="username" value="{{ $user->username }}" readonly style="background-color: #eee; width: 250px; padding: 5px; border: 1px solid #999;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td align="left">Password Baru</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="password" id="password" name="password" required style="width: 250px; padding: 5px;">
                                            </td>
                                        </tr>


                                        <tr>
                                            <td align="left">
                                                <input type="checkbox" id="showPassword" onclick="togglePassword()">
                                                <label for="showPassword" style="cursor:pointer;">Lihat Password</label>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td align="center">
                                                <br>
                                                <button type="submit" style="width: 100%; padding: 10px; cursor: pointer;">Simpan Password Baru</button>
                                            </td>
                                        </tr>
                                    </table>
                                </form>

                                <br>
                                <a href="{{ url('/login') }}" style="text-decoration: none; color: blue;">← Kembali ke Login</a>
                            </center>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

    <script>
    function togglePassword() {
        var pass = document.getElementById("password");
        var confirmPass = document.getElementById("password_confirmation");

        if(pass.type === "password") {
            pass.type = "text";
            confirmPass.type = "text";
        } else {
            pass.type = "password";
            confirmPass.type = "password";
        }
    }
    </script>

</body>
</html>