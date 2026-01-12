<div style="width: 60%; margin: 20px auto; border: 1px solid #000; padding: 20px; border-radius: 8px;">

    <!-- HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>EDIT PROFIL</h3>
        <form action="/tambah-akun" method="GET" style="margin: 0;">
            <button type="submit" style="padding: 6px 12px;">Tambah Akun</button>
        </form>
    </div>

    <!-- FORM EDIT PROFIL -->
    <form action="/update-profil-admin" method="POST">
        @csrf

        <!-- Username -->
        <div style="margin-bottom: 15px;">
            <label for="username" style="display:block; margin-bottom:5px;">Username</label>
            <input type="text" name="username" id="username" value="{{ $user->username }}" required style="width: 100%; padding: 6px;">
        </div>

        <!-- Password Baru (masked by default) -->
        <div style="margin-bottom: 15px;">
            <label for="passInput" style="display:block; margin-bottom:5px;">Password Baru</label>
            <input type="password" name="password" id="passInput" value="{{ $generatedPassword }}" style="width: 100%; padding: 6px; margin-bottom:5px;">
            <div>
                <input type="checkbox" onclick="togglePassword()"> <small>Lihat Password</small>
            </div>
            <p style="font-size: 12px; color: gray; margin-top:5px;">
            </p>
        </div>

        <!-- Tombol Simpan & Batal -->
        <div style="margin-top: 20px;">
            <button type="submit" style="padding: 6px 12px; margin-right: 10px;">Simpan Perubahan</button>
            <a href="/dashboard-admin" style="text-decoration: none;">
                <button type="button" style="padding: 6px 12px;">Batal / Kembali</button>
            </a>
        </div>
    </form>

</div>

<script>
function togglePassword() {
    var x = document.getElementById("passInput");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>
