<?php
include "koneksi.php";
$query 		= mysql_query("SELECT * FROM PELANGGAN ORDER BY IDPELANGGAN ASC");
$jlhdata	= mysql_num_rows($query);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Laporan Tarif</title>
<style type="text/css">
*{
	font-family:Tahoma, Geneva, sans-serif;
}
#tabel thead th{
	height:40px;
	background-color:#666;
	color:#FFF;
	font-weight:bold;
	border:1px solid #333;
}
#tabel tbody tr td{
	border:1px solid #333;
	padding-left:10px;
	height:30px;
}
</style>
</head>

<body onload="window.print();"><center>
<h1>LAPORAN PELANGGAN</h1>
<hr width="790px" align="center"/>

<table id="tabel">
<thead>
	<th width="40px">No.</th>
    <th width="100px">ID Pelanggan</th>
    <th width="100px">No. Meter</th>
    <th width="120px">Nama Pelanggan</th>
    <th width="180px">Alamat</th>
    <th width="80px">NO. TELP</th>
    <th width="100px">ID DAYA</th>
</thead>
<tbody>
<?php
$no=1;
while($data=mysql_fetch_array($query)){
?>
	<tr>
    	<td align="center"><?php echo $no.".";?></td>
        <td><?php echo $data['idpelanggan']; ?></td>
        <td><?php echo $data['nometer']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo substr($data['alamat'],0,20)."..."; ?></td>
        <td><?php echo $data['telepon']; ?></td>
        <td><?php echo $data['idtarif']; ?></td>
    </tr>
<?php $no++;} ?>
</tbody>
</table>
</body>
</html>