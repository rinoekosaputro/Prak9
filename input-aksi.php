<?php
include 'koneksi.php';

$npm = $_POST['npm'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

$query = "INSERT INTO mahasiswa (npm, nama, alamat, kelas)
VALUES ('$npm', '$nama', '$alamat', '$kelas')";

mysqli_query($host, $query) or die(mysqli_error($host));

header("location:index.php?pesan=input");
?>