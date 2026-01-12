<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Kepala Sekolah</title>
</head>
<body>

<div style="
    width:70%;
    margin:40px auto;
    border:1px solid #000;
    padding:30px;
    border-radius:12px;
">

    <h2>EDIT PROFIL</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="/update-profil-kepalasekolah" method="POST">
        @csrf

        <!-- USERNAME -->
        <label>Username</label><br>
        <input type="text"
               name="username"
               value="{{ $user->username }}"
               required
               style="width:100%; padding:10px;">
        <br><br>

        <!-- PASSWORD (ISI HASH DARI DATABASE) -->
        <label>Password Baru</label><br>
        <input type="password"
               name="password"
               id="password"
               value="{{ $user->password }}"
               style="width:100%; padding:10px;">
        <br>

        <input type="checkbox" onclick="togglePassword()"> Lihat Password
        <br><br>

        <button type="submit" style="padding:8px 20px;">Simpan Perubahan</button>
        <a href="/dashboard-kepalasekolah">
            <button type="button" style="padding:8px 20px; margin-left:10px;">
                Batal 
            </button>
        </a>
    </form>
</div>

<script>
function togglePassword(){
    let p = document.getElementById("password");
    p.type = (p.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
