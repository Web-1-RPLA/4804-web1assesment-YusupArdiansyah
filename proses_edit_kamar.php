<?php
require_once "koneksi.php";

$id= mysqli_real_escape_string($conn, trim($_GET['id']));
$nomor_kamar= mysqli_real_escape_string($conn, trim($_POST['nomor_kamar']));
$tipe_kamar= mysqli_real_escape_string($conn, trim($_POST['tipe_kamar']));
$harga_per_malam= mysqli_real_escape_string($conn, trim($_POST['harga_per_malam']));
function ifempty($data, $input) {
    if(empty($input)){
    echo $data." is required";
    exit();
    }
}

ifempty('nomor_kamar', $nomor_kamar);
ifempty('tipe_kamar', $tipe_kamar);
ifempty('harga_per_malam', $harga_per_malam);   

$sql = "UPDATE kamar SET nomor_kamar = '$nomor_kamar', tipe_kamar = '$tipe_kamar', harga_per_malam = '$harga_per_malam' WHERE id = '$id'";
if(mysqli_query($conn, $sql)){
    header ("location: kamar.php");
}
?>