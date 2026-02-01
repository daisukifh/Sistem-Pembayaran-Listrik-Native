<?php 
include 'koneksi.php';
$no=$_GET['idtarif'];
mysql_query("delete from tarif where idtarif='$no'");
header("location:tarif.php");

?>