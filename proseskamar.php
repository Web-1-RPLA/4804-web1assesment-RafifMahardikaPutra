<?php
require_once "koneksi.php";

if (!isset($_POST['nama'])) {
    echo "<p>Nama tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['ktp'])) {
    echo "<p>No KTP tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['hp'])) {
    echo "<p>No HP tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['Alamat'])) {
    echo "<p>Alamat tidak boleh kosong.</p>";
    exit();
}

$sql = "UPDATE kamar SET nama='$_POST[nama]',ktp='$_POST[ktp]',hp='$_POST[hp]',alamat='$_POST[alamat]' WHERE id=$_GET[id]";
if (mysqli_query($conn, $sql)) {
    header("refresh:1;url=tamu.php");
    echo "<p>Data berhasil diubah.</p>";
} else {
    echo "<p>Data gagal diubah</p>";
}
?>