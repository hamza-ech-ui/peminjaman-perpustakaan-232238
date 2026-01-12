<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Sandi Siswa</title>
</head>
<body style="margin:0; padding:0;">

    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="height: 100vh;">
        <tr>
            <td align="center" valign="middle">
                
                <table border="1" cellpadding="20" cellspacing="0" bgcolor="#f9f9f9" style="border-collapse: collapse; border: 1px solid #ccc;">
                    <tr>
                        <td>
                            <center>
                                <h2>Lupa Sandi Siswa</h2>
                                <hr>

                                {{-- Pesan Sukses --}}
                                @if(session('success'))
                                    <p style="color:green"><b>{{ session('success') }}</b></p>
                                @endif

                                {{-- Pesan Error --}}
                                @if(session('error'))
                                    <p style="color:red"><b>{{ session('error') }}</b></p>
                                @endif

                                <form action="/lupa-sandi-siswa/reset" method="POST">
                                    @csrf
                                    <table border="0" cellpadding="5">
                                        <tr>
                                            <td align="left"><label>Username</label></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="text" value="{{ $user->username }}" readonly style="background-color: #eee; width: 250px; padding: 5px; border: 1px solid #999;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td align="left"><label>Password Baru</label></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="password" id="password" name="password" required style="width: 250px; padding: 5px;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td align="left">
                                                <input type="checkbox" id="showPassword" onclick="togglePassword()">
                                                <label for="showPassword" style="cursor:pointer; font-size: 14px;">Lihat Password</label>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td align="center">
                                                <br>
                                                <button type="submit" style="width: 100%; padding: 10px; cursor: pointer;">Reset Password</button>
                                            </td>
                                        </tr>
                                    </table>
                                </form>

                                <br>
                                <a href="/dashboard-siswa" style="text-decoration: none; color: blue;">← Kembali</a>
                            </center>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

    <script>
    function togglePassword() {
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
    </script>

</body>
</html>