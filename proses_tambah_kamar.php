<?php
require_once "koneksi.php";

$nomor_kamar= mysqli_real_escape_string($conn, trim($_POST['nomor_kamar']));
$tipe_kamar= mysqli_real_escape_string($conn, trim($_POST['tipe_kamar']));
$harga_per_malam = mysqli_real_escape_string($conn, trim($_POST['harga_per_malam']));


function ifempty($data, $input) {
    if(empty($input)){
    echo $data." is required";
    exit();
    }
}

ifempty('nomor_kamar', $nomor_kamar);
ifempty('tipe_kamar', $tipe_kamar);
ifempty('harga_per_malam', $harga_per_malam);

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam) value ('$nomor_kamar', '$tipe_kamar', '$harga_per_malam')";
if(mysqli_query($conn, $sql)){
    header ("location: kamar.php");
    exit();
}
?>