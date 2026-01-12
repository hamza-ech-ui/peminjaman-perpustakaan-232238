<div style="width: 400px; margin: 50px auto; text-align: left; border: 1px solid #ccc; padding: 20px; border-radius: 8px;">
    <h3 style="text-align: center;">Edit Akun</h3>

    <form action="/admin/update-akun/{{ $user->id }}" method="POST">
        @csrf

        <label for="nama_user">Nama User</label><br>
        <input type="text" id="nama_user" name="nama_user" value="{{ $user->nama_user }}" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" value="{{ $user->username }}" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label for="password">Password Baru (kosongkan jika tidak diganti)</label><br>
        <input type="password" id="password" name="password" placeholder="Password baru" style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <div style="text-align: center;">
            <button type="submit" style="padding: 8px 16px;">Simpan Perubahan</button>
            <a href="/admin/kelola-pengguna"><button type="button" style="padding: 8px 16px;">Batal</button></a>
        </div>
    </form>
</div>
