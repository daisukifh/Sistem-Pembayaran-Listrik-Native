<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan Layout Bootstrap</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/cssku.css">
    
    <?php
include "koneksi.php";
if(isset($_POST['idbayar'])){
	$idbayar		= $_POST['idbayar'];
	$idpelanggan 	= $_POST['idpelanggan'];
	$tanggal		= $_POST['tanggal'];
	$tarif          = $_POST['tarif'];
	$bulan	 		= $_POST['bulan'];
	$tahun			= $_POST['tahun'];
	$jlhmeter		= $_POST['jumlahmeter'];
	$jlhbayar		=($tarif * $jlhmeter);
	$biayaadmin		= $_POST['biayaadmin'];
	$denda			= $_POST['denda'];
	$total			=($jlhbayar + $biayaadmin + $denda);
	$bayar			=  $_POST['bayar'];
	$kembalian		=($bayar - $total);
	$querycek	= mysql_query("SELECT * FROM PEMBAYARAN WHERE idpelanggan = '$idpelanggan' AND bulan='$bulan' AND tahun='$tahun'");
	$jlhdata	= mysql_num_rows($querycek);
	if($jlhdata>0){
		echo "<script>alert('Data pembayaran pelanggan : ".$idpelanggan." untuk bulan :".$bulan."-".$tahun." sudah ada !');history.back();</script>";
    }else{
		$query		= mysql_query("INSERT INTO PEMBAYARAN VALUES('$idbayar','$idpelanggan','$tanggal','$tarif','$bulan','$tahun','$jlhmeter','$jlhbayar','$biayaadmin','$denda','$total','$bayar','$kembalian')");	
		echo "<script>alert('Data Pembayaran berhasil disimpan!');</script>";
	}
}

if(isset($_GET['search'])){
	$kunci = $_GET['search'];
	$querytampil 	= mysql_query("SELECT * FROM PEMBAYARAN WHERE idbayar='$kunci' or idpelanggan='$kunci' or bulan like '%$kunci%' or tahun like '%$kunci%'");
}else{
	$kunci = "";
	$querytampil 	= mysql_query("SELECT * FROM PEMBAYARAN ORDER BY idpelanggan ASC");
}
$jlhdatapembayaran	= mysql_num_rows($querytampil);
?>

<?php
function randomidbayar(){
	$alphabet ="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
	$code = array();
	$panjangcode = strlen($alphabet)-1;
	for($i = 0; $i < 12; $i++)
	{
		$n = rand(0, $panjangcode);
		$code[] = $alphabet[$n];
	}
	return implode($code);
}
$idbayar_random = randomidbayar();
?>

</head>
<body>
    <div class="header">
        <a class="judul"><img src="images/headeradmin.jpg" height="170px"></a>
       <ul class="nav navbar-nav" style="float:right; margin-top:130px;">
          <li class="active"><a href="index.php"><font size="4" color="#CCCCCC">PELANGGAN</font></a></li>
 		  <li><a href="penggunaan.php"><font size="4" color="#CCCCCC">PENGGUNAAN</font></a></li>
			 		  <li><a href="pembayaran.php"><font size="4" color="#CCCCCC">PEMBAYARAN</font></a></li>        
          <li><a href="../logout.php"><font size="4" color="#CCCCCC">LOGOUT</font></a></li>
        </ul>
    </div>
    
    <nav role="navigation" class="navbar navbar-default">
      <!-- Brand and toggle get grouped for better mobile display -->
      <div class="navbar-header">
        <button type="button" data-target="#navbarCollapse" data-toggle="collapse" class="navbar-toggle">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        <a href="#" class="navbar-brand" style="margin-left:10px;"><?php
session_start();

$nama = ( isset($_SESSION['nama_user']) ) ? $_SESSION['nama_user'] : '';
?><i class="icon-user"> <span style="color:red"><?php echo $nama;?></span></i></a>
      </div>
      <!-- Collection of nav links, forms, and other content for toggling -->
      <div id="navbarCollapse" class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
		<center><marquee height="20px" width="400px" style="margin-left:350px; margin-top:10px;">BAYAR LISTRIK SEBELUM KENA DENDA</marquee></center> 
        </ul>
        <form role="search" class="navbar-form navbar-right">
         <img src="images/LOGO-RPL.png" width="60px" height="40px">
        </form>
        
      </div>
    </nav>
    
             
    <br><div class="container">
         
          <div id="form" class="panel panel-default col-lg-12">
            <div class="panel-heading">
    			<h1 class="panel-title">Form Input:</h1>
    		</div>
    		<div class="panel-body">
				<form id="formdata" method="post" target="_self" class="form-horizontal">
               <label class="control-label" for="idbayar">ID Bayar: <sub>(Auto Generate)</sub></label>
                <input type="text" id="idbayar" name="idbayar" class="form-control" value="<?php echo $idbayar_random;?>" readonly>
                <label class="control-label" for="idpelanggan">ID Pelanggan:</label>
                <select id="idpelanggan" name="idpelanggan" class="form-control dropdown-toggle" onChange="ambil_data();" autofocus>
				<option value="" class="dropdown-header">-Pilih ID Pelanggan-</option>
				<?php
				$querypelanggan = mysql_query("SELECT * FROM PELANGGAN");
				$jlhdatapelanggan = mysql_num_rows($querypelanggan);
				if($jlhdatapelanggan >0 ){
				while($datapelanggan = mysql_fetch_array($querypelanggan)){
				?>
                <option value="<?php echo $datapelanggan['idpelanggan']; ?>"><?php echo $datapelanggan['idpelanggan']; ?></option>
                <?php } }?>
                </select>
               <label class="control-label" for="status">Keterangan:</label>
                <select id="idtarif" name="tarif" class="form-control dropdown-toggle">
                	<option value="" class="dropdown-header">-Pilih Tarif-</option>
                <?php
				include "koneksi.php";
				$querytarif = mysql_query("SELECT * FROM TARIF");
				$jlhdatatarif = mysql_num_rows($querytarif);
				if($jlhdatatarif >0 ){
				while($datatarif = mysql_fetch_array($querytarif)){
				?>
                <option value="<?php echo $datatarif['tarif']; ?>"><?php echo $datatarif['tarif']; ?></option>
                <?php } }?>
                </select>
                <label class="control-label" for="tanggal">Tanggal Bayar:</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" placeholder="Tgl. Bayar" required onChange="hitungdenda();" onClick="hitungdenda();">
                <label class="control-label" for="bulan">Bulan Pemakaian:</label>
                <select id="bulan" name="bulan" class="form-control" onChange="ambil_datameter();">
                	<option value="" class="dropdown-header">-Pilih Bulan-</option>
                    <option value="Januari">Januari</option>
                    <option value="Februari">Februari</option>
                    <option value="Maret">Maret</option>
                    <option value="April">April</option>
                    <option value="Mei">Mei</option>
                    <option value="Juni">Juni</option>
                    <option value="Juli">Juli</option>
                    <option value="Agustus">Agustus</option>
                    <option value="September">September</option>
                    <option value="Oktober">Oktober</option>
                    <option value="Nopember">Nopember</option>
                    <option value="Desember">Desember</option>
                </select>
                <label class="control-label" for="tahun">Tahun Pemakaian:</label>
                <select id="tahun" name="tahun" class="form-control" onChange="ambil_datameter();">
                	<option value="" class="dropdown-header">-Pilih Tahun-</option>
                	<option value="2016">2016</option>
                    <option value="2017">2017</option>
                    <option value="2018">2018</option>
                    <option value="2019">2019</option>
                    <option value="2020">2020</option>	
                </select>
                <label class="control-label" for="jumlahmeter">Jumlah Meter:</label>
                <div id="datameter">
                <input type="number" id="jumlahmeter" name="jumlahmeter" class="form-control" placeholder="Jumlah Meter">
                <label class="control-label" for="jumlahbayar">Jumlah Bayar Rp:</label>
                <input type="number" id="jumlahbayar" name="jumlahbayar" class="form-control" placeholder="Jumlah Bayar" readonly>
                </div>
                
                <label class="control-label" for="biayaadmin">Biaya Admin Rp:</label>
                <input type="number" min="2000" max="100000" step="500" id="biayaadmin" name="biayaadmin" class="form-control" placeholder="Biaya Admin" required onChange="hitungtotal();" onClick="hitungtotal();" onKeyUp="hitungtotal();" onKeyPress="hitungtotal();">
                <label class="control-label" for="denda">Denda Rp: <sub>(5% x Jumlah Bayar)</sub></label>
                <input type="number" id="denda" name="denda" class="form-control" placeholder="Rp." onChange="hitungtotal();" onClick="hitungtotal();">
                <label class="control-label" for="totalbayar">Total Bayar Rp:</label>
                <input type="number" id="totalbayar" name="totalbayar" class="form-control" placeholder="Rp." readonly onChange="hitungtotal();" onClick="hitungtotal();">
                <label class="control-label" for="bayar">Bayar Rp:</label>
                <input type="number" min="0" max="1000000" id="bayar" name="bayar" class="form-control" placeholder="Rp." required onChange="hitungbayar();" onClick="hitungbayar();" onKeyUp="hitungbayar();" onKeyPress="hitungbayar();">
                <label class="control-label" for="kembalian">Kembalian Rp:</label>
                <input type="number" id="kembalian" name="kembalian" class="form-control" placeholder="Rp." readonly>              
                <input type="hidden" id="formpembayaran" name="formpembayaran" value="formpembayaran">
                <div class="panel-footer">
                <button id="simpan" type="submit" class="btn btn-info" data-loading-text="Loading...">Simpan</button>
                <button id="batal" type="reset" class="btn btn-warning" data-loading-text="Loading..." style="float:right;">Batal</button>
                </div>
                </form>
        	</div></div>
         
         
      </div>
      <div class="container">
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div></div>
</div><br>
</body>
</html>