<?php 
include 'koneksi.php';
$no=$_GET['idpelanggan'];
mysql_query("delete from pembayaran where idpelanggan='$no'");
header("location:pembayaran.php");

?>