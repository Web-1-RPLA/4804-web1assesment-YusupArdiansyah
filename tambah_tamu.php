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
    <h2>Tambah Tamu Baru</h2>
    <form action="proses_tambah_tamu.php" method="POST">
        <label for="nama">Nama Lengkap </label><br>
        <input type="text" name="nama" id="">
        <br>
        <label for="no_ktp">No KTP </label><br>
        <input type="text" name="no_ktp" id="">
        <br>
        <label for="no_hp">No HP </label><br>
        <input type="text" name="no_hp" id="">
        <br>
        <label for="alamat">Alamat </label><br>
        <input type="text" name="alamat" id="">
        <br>
        <input type="submit" value="Simpan Tamu">
        <a href="kamar.php">Batal</a>
    </form>
</body>
</html>