<?php
include "koneksi.php";
$query 		= mysql_query("SELECT * FROM TARIF ORDER BY IDTARIF ASC");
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
<h1>LAPORAN TARIF</h1>
<hr width="650px" align="center"/>

<table id="tabel">
<thead>
	<th width="50px">No.</th>
    <th width="150px">ID Tarif</th>
    <th width="140px">Daya</th>
    <th width="160px">Tarif (Rp.)</th>
    <th width="150px">Keterangan</th>
</thead>
<tbody>
<?php
$no=1;
while($data=mysql_fetch_array($query)){
?>
	<tr>
    	<td align="center"><?php echo $no.".";?></td>
        <td><?php echo $data['idtarif']; ?></td>
        <td><?php echo $data['daya']; ?></td>
        <td><?php echo "Rp. ".$data['tarif']; ?></td>
        <td><?php echo $data['status']; ?></td>
    </tr>
<?php $no++;} ?>
</tbody>
</table>
</body>
</html>