<?php
require_once "koneksi.php";

$nama= mysqli_real_escape_string($conn, trim($_POST['nama']));
$no_ktp= mysqli_real_escape_string($conn, trim($_POST['no_ktp']));
$no_hp= mysqli_real_escape_string($conn, trim($_POST['no_hp']));
$alamat= mysqli_real_escape_string($conn, trim($_POST['alamat']));

function ifempty($data, $input) {
    if(empty($input)){
    echo $data." is required";
    exit();
    }
}

ifempty('nama', $nama);
ifempty('no_ktp', $no_ktp);
ifempty('no_hp', $no_hp);
ifempty('alamat', $alamat);

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) value ('$nama', '$no_ktp', '$no_hp', '$alamat')";
if(mysqli_query($conn, $sql)){
    header ("location: tamu.php");
    exit();
}
?>