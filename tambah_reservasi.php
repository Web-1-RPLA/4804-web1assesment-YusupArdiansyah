<?php
require_once "koneksi.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Reservasi</title>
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
    <form action="proses_tambah_kamar.php" method="POST">
        <label for="tamu">Tamu</label><br>
        <select name="tipe_kamar">
            <option value="1"></option>
            <option value="2"></option>
        </select>
        <label for="kamar">Kamar</label>
        <input type="text" name="kamar" id="">
        <select name="tipe_kamar">
            <option value="1"></option>
            <option value="2"></option>
        </select>
        <br><br>
        <label for="check_in">Tanggal Check-In</label><br>
        <input type="datetime-local" name="check_in" id="">
        <br>
        <br>
        <label for="check_out">Tanggal Check-Out </label><br>
        <input type="datetime-local" name="check_out" id="">
        <br>
        <input type="submit" value="Simpan Kamar">
        <a href="reservasi.php">Batal</a>
    </form>
</body>
</html>