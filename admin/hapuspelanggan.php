<?php 
include 'koneksi.php';
$no=$_GET['idpelanggan'];
mysql_query("delete from pelanggan where idpelanggan='$no'");
header("location:index.php");

?>