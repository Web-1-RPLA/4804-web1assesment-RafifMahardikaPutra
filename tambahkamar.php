<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500042 Rafif Mahardika Putra</title>
</head>
<body>
    <div class="container">
        <h1>Tambah Kamar baru</h1>
        <form action="proseskamar.php" method="POST">
        Nomor Kamar: <br/>
        <input type="text" name="nomorkamar" size="70"><br/>
        <br/>
        <label for="kamar">tipe kamar: </label>
        <select id="kamar" name="tipekamar" required>
            <option value="1">single</option>
            <option value="2">double</option>
        </select>
        <br/>
        harga per malam:<br/>
        <input type="text" name="harga"><br/>


        <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>