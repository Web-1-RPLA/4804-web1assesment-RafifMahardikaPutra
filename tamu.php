<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500042 Rafif Mahardika Putra</title>
</head>
    <script>
        function confirmDelete(id) {
            if (confirm("Hapus data ini?") == true) {
                window.location.href = 'hapustamu.php?>id=' + id;

            }
        }
    </script>
<body>
    <h1>Data Tamu</h1>
    <a href="index.php">Home</a>
    <a href="tambahtamu.php">Tambah Tamu</a>

    <?php
        require_once "koneksi.php";
        
        $sql = "SELECT * FROM tamu ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("Error: ". mysqli_error($conn));
        } 
        
        if (mysqli_num_rows($result) > 0) {
        
        } else {
            echo '<div class="empty-message">Belum ada data tamu</div>';
        }
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No KTP</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $nomor = 0;
        while ($row =mysqli_fetch_array($result)) {
            $nomor++;
        ?>

        <tr>
            <td><?php echo $nomor; ?></td>
            <td><b> <?php echo $row[1]; ?></b><br/> <?php echo $row[2]; ?></td>
            <td><?php echo $row[3];?></td>
            <td>
                <a href="tambahtamu.php?id=<?php echo $row['id']; ?>">edit</a>
                <a href="#" onclick="confirmDelete(<?php echo $row['id'];?>)">Hapus</a>
            </td>
        </tr>
        <?php 
        }
        ?>
    </table>
</body>
</html>