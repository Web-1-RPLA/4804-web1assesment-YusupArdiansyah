<?php
require_once "koneksi.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM kamar WHERE id = '$id'");
$row = mysqli_fetch_assoc($result);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tamu</title>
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
    <h2>Tambah Kamar Baru</h2>
    <form action="proses_edit_kamar.php?id=<?= $id ?>" method="POST">
        <label for="nomor_kamar">Nomor Kamar</label><br>
        <input type="text" name="nomor_kamar" id="" value="<?= $row['nomor_kamar'] ?>">
        <br><br>
        <label for="tipe_kamar">Tipe Kamar</label><br>
        <select name="tipe_kamar">
            <option value="1">Single</option>
            <option value="2">Double</option>
        </select>
        <br>
        <br>
        <label for="harga_per_malam">Harga Per Malam </label><br>
        <input type="text" name="harga_per_malam" id="" value="<?= $row['harga_per_malam'] ?>">
        <br>
        <input type="submit" value="Simpan Kamar">
        <a href="kamar.php">Batal</a>
    </form>
</body>
</html>