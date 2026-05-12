<?php
require_once "koneksi.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM tamu WHERE id = '$id'");
$row = mysqli_fetch_assoc($result);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tamu</title>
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
    <h2>Edit Tamu</h2>
    <form action="proses_edit_tamu.php?id=<?= $id ?>" method="POST">
        <label for="nama">Nama Lengkap </label><br>
        <input type="text" name="nama" id="" value="<?= $row['nama'] ?>">
        <br>
        <label for="no_ktp">No KTP </label><br>
        <input type="text" name="no_ktp" id="" value="<?= $row['no_ktp'] ?>">
        <br>
        <label for="no_hp">No HP </label><br>
        <input type="text" name="no_hp" id="" value="<?= $row['no_hp'] ?>">
        <br>
        <label for="alamat">Alamat </label><br>
        <input type="text" name="alamat" id="" value="<?= $row['alamat'] ?>">
        <br>
        <input type="submit" value="Simpan Tamu">
        <a href="tamu.php">Batal</a>
    </form>
</body>
</html>