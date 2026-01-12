<div style="width: 400px; margin: 50px auto; text-align: left; border: 1px solid #ccc; padding: 20px; border-radius: 8px;">
    <h3 style="text-align: center; margin-bottom: 20px;">TAMBAH AKUN BARU</h3>

    <!-- Tampilkan error validasi -->
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/simpan-akun" method="POST">
        @csrf

        <label for="nama_user">Nama User</label><br>
        <input type="text" id="nama_user" name="nama_user" placeholder="Nama lengkap" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" placeholder="Username" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" placeholder="Password" required style="width: 100%; padding: 8px; margin-bottom: 5px;"><br>

        <!-- Checkbox lihat password -->
        <input type="checkbox" id="showPassword" onclick="togglePassword()">
        <label for="showPassword">Lihat Password</label><br><br>

        <label for="role">Role</label><br>
        <select id="role" name="role" required style="width: 100%; padding: 8px; margin-bottom: 15px;">
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="siswa">Siswa</option>
            <option value="kepala_sekolah">Kepala Sekolah</option>
        </select><br>

        <!-- Tombol Simpan, Batal, Kembali, Lihat Akun -->
        <div style="text-align: center;">
            <button type="submit" style="padding: 8px 16px; margin-right: 5px;">Simpan Akun</button>
            <a href="/admin/kelola-pengguna">
                <button type="button" style="padding: 8px 16px; margin-right: 5px;">Batal</button>
            </a>
            <a href="/edit-profil-admin">
                <button type="button" style="padding: 8px 16px; margin-right: 5px;">Kembali</button>
            </a>
            <a href="/admin/kelola-pengguna" style="text-decoration: none;">
               <button type="button" style="padding: 8px 16px;">Lihat Akun</button>
             </a>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    var passwordField = document.getElementById("password");
    passwordField.type = (passwordField.type === "password") ? "text" : "password";
}
</script>
