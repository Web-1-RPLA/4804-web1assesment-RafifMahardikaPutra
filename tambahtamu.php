<?php 
require_once "koneksi.php";
$id = $_GET["id"];
$query = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$row = mysqli_fetch_array($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $ktp = $_POST['ktp'];
    $hp = $_POST['hp'];
    $alamat = $_POST['ktp'];
    mysqli_query($conn, "UPDATE tamu SET nama='$nama', ktp='$ktp', hp='$hp', alamat='$alamat' WHERE id='$id'");
    header("Location: tamu.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500042 Rafif Mahardika Putra</title>
</head>
<body>
    <div class="container">
        <h1>Tambah tamu</h1>
        <form action="prosestamu.php?id=<?php echo $id?>" method="POST">
        Nama<br/>
        <input type="text" name="nama" value="<?php echo $row['nama']; ?>"> <br/>
        No KTP: <br/>
        <input type="text" name="ktp" value="<?php echo $row['ktp']; ?>"> <br/>
        No HP: <br/>
        <input type="text" name="hp" value="<?php echo $row['hp']; ?>"> <br/>
        Alamat: <br/>
        <textarea name="alamat" rows="10"><?php echo $row['alamat']; ?></textarea>
        <button type="submit">Simpan</button>
        <a href="tamu.php">Batal</a>

        </form>
    </div>
</body>
</html>