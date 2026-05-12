<?php
require_once "koneksi.php";

$sql= "SELECT * FROM kamar";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar</title>
    <script>
        function confirmationDelete(id) {
            if (confirm("Yakin ingin menghapus?")) {
                window.location.href = "hapus_kamar.php?id="+id;
            }
        }
    </script>

    <style>
        body {text-align: center; font-family: Arial, sans-serif; background-color: #f8f1e9; margin:0; padding:0}
        header {background-color: #8B4513; color: white; padding: 25px 0; text-align:center;}
        nav {background-color: #343a40; overflow:hidden;}
        nav a {float:left; display:block; color:white; padding:14px 20px; text-decoration:none;}
        nav a:hover {background-color:#ddd; color:black;}
        .content {text-align:center; margin-top:60px; padding:20px;}
        footer {background-color:#343a40; color:white; padding:12px; text-align:center; position:fixed; bottom:0; width:100%;}
    </style>
</head>
<body>
    <h1>Data Kamar</h1>
    <a href="index.php">Home</a>
    <a href="tambah_kamar.php">Tambah Kamar</a> 
    <br><hr>

    <?php 
    if (mysqli_num_rows($result) > 0) {
        ?>
        <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nomor_kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($result)) {
                ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nomor_kamar']) ?></td>
                <td><?= htmlspecialchars($row['tipe_kamar']) ?></td>
                <td><?= htmlspecialchars($row['harga_per_malam']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><a href="edit_kamar.php?id=<?= $row['id']?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id']?>)">Hapus</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
    } else {
        echo "Belum ada data kamar.";
    }
    
    ?>
   
</body>
</html>