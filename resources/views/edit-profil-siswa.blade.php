<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Siswa</title>
</head>
<body>

<!-- LOGOUT POJOK KANAN -->
<table width="100%">
    <tr>
        <td align="right">
            <form action="/logout" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </td>
    </tr>
</table>

<div style="
    width:60%;
    margin:30px auto;
    border:1px solid #000;
    padding:25px;
    border-radius:12px;
">

<h2>EDIT PROFIL</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="/update-profil-siswa" method="POST">
@csrf

<label>Username</label><br>
<input type="text"
       name="username"
       value="{{ $siswa->username }}"
       required
       style="width:100%; padding:8px;">
<br><br>

<label>Password Baru</label><br>
<input type="password"
       name="password"
       id="password"
       value="{{ $siswa->password }}"
       style="width:100%; padding:8px;">
<br>

<input type="checkbox" onclick="togglePassword()"> Lihat Password
<br><br>

<button type="submit">Simpan</button>
<a href="/dashboard-siswa">
    <button type="button">Kembali</button>
</a>

</form>
</div>

<script>
function togglePassword() {
    let p = document.getElementById("password");
    p.type = (p.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
