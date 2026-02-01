<?php 
include 'koneksi.php';
$no=$_GET['idpelanggan'];
mysql_query("delete from penggunaan where idpelanggan='$no'");
header("location:penggunaan.php");

?>