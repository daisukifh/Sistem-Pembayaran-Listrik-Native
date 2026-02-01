
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Cetak Struk</title>
<style type="text/css">
*{
	font-family:"Courier New";
}
.tabel tr{
	height:30px;
}
#kotak{
	border:1px dotted #333333;
	width:400px;
	padding:5px 5px 5px;
}
</style>
</head>

<body onload="window.print();">
<div id="kotak">
<h1>STRUK PEMBAYARAN</h1>
<hr width="400px" align="left"/>
<table class="tabel" width="400px">
<tr>
<?php
include("koneksi.php");
?>
	<?php
	$id	= $_REQUEST['idpelanggan'];
$query=mysql_query("SELECT * FROM pelanggan where idpelanggan='$id'");
while($b=mysql_fetch_array($query)){
?>
	<td>Nama : <?php echo $b['nama'];?></td>
    <?php } ?>
</tr>
<tr>
<?php
include "koneksi.php";
$id	= $_REQUEST['idpelanggan'];
$query 		= mysql_query("SELECT * FROM pembayaran where idpelanggan='$id'");
$jlhdata	= mysql_num_rows($query);
$data	= mysql_fetch_array($query);
?>
	<td>Tanggal : <?php echo $data['tanggal'];?></td>
</tr>
<tr>
	<td>ID Bayar : <b><?php echo $data['idbayar'];?></b></td>
</tr>
<tr>
	<td>Bulan : <?php echo $data['bulan'];?></td><td>Tahun : <?php echo $data['tahun'];?></td>
</tr>
<tr>
	<td>ID Pelanggan : <?php echo $data['idpelanggan'];?></td>
</tr>
<tr>
	<td>Jlh. Meter : <?php echo $data['jumlahmeter'];?>/Kwh</td><td>Tarif Rp. <?php echo number_format($data['tarif'],2);?></td>
</tr>
<tr height="20px">
	<td colspan="2"></td>
</tr>
<tr>
	<td>Jumlah Bayar</td><td>: Rp. <?php echo number_format($data['jumlahbayar'],2);?></td>
</tr>
<tr>
	<td>Biaya Admin</td><td>: Rp. <?php echo number_format($data['biayaadmin'],2);?></td>
</tr>
<tr>
	<td>Denda</td><td>: Rp. <?php echo number_format($data['denda'],2);?></td>
</tr>
<tr>
	<td>Total Bayar</td><td>: Rp. <b><?php echo number_format($data['totalbayar'],2);?></b></td>
</tr>
<tr>
	<td>Bayar</td><td>: Rp. <?php echo number_format($data['bayar'],2);?></td>
</tr>
<tr>
	<td>Kembalian</td><td>: Rp. <?php echo number_format($data['kembalian'],2);?></td>
</tr>
<tr height="20px">
	<td colspan="2"></td>
</tr>
<tr>
	<td colspan="2" align="center"><b>Terima Kasih.</b></td>
</tr>

</table>
</div>
</body>
</html>