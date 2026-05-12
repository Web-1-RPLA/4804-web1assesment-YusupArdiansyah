<?php
require_once "koneksi.php";

$id= mysqli_real_escape_string($conn, trim($_GET['id']));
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

$sql = "UPDATE tamu SET nama = '$nama', no_ktp = '$no_ktp', no_hp = '$no_hp', alamat = '$alamat' WHERE id = '$id'";
if(mysqli_query($conn, $sql)){
    header ("location: tamu.php");
}
?>