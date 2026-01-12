<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Buku</h2>

<form action="/updatebuku/{{ $buku->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Judul Buku<br>
        <input type="text" name="judul_buku" value="{{ $buku->judul_buku }}" required>
    </p>

    <p>
        Penerbit<br>
        <input type="text" name="penerbit" value="{{ $buku->penerbit }}" required>
    </p>

    <p>
        Jenis Buku<br>
        <input type="text" name="jenis_buku" value="{{ $buku->jenis_buku }}" required>
    </p>

    <button type="submit">Update</button>
    <a href="/listbuku">Batal</a>
</form>

</body>
</html>
