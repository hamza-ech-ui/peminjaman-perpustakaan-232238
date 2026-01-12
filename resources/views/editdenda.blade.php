<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Biaya Denda</title>
</head>
<body>

<center>
    <h2>Edit Biaya Denda</h2>

    <form action="/updatedenda" method="POST">
        @csrf

        <table border="0" cellpadding="8" cellspacing="0">
            <tr>
                <td><label for="biaya_denda">Biaya Denda</label></td>
                <td>
                    <input 
                        type="number" 
                        name="biaya_denda" 
                        id="biaya_denda" 
                        value="{{ $denda->biaya_denda }}" 
                        placeholder="Masukkan nominal denda"
                        required
                    >
                </td>
            </tr>

            <tr>
                <td colspan="2" align="center">
                    <button type="submit">Update</button>
                    <button type="button" onclick="location.href='/biaya-denda'">Kembali</button>
                </td>
            </tr>
        </table>
    </form>
</center>

</body>
</html>
