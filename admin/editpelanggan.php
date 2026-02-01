<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan Layout Bootstrap</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/cssku.css">
</head>
<body>
    <div class="header">
        <a class="judul"><img src="images/headeradmin.jpg" height="170px"></a>
      <ul class="nav navbar-nav" style="float:right; margin-top:130px; margin-right:200px;">
          <li class="active"><a href="index.php"><font size="4" color="#CCCCCC">PELANGGAN</font></a></li>
 		  <li><a href="tarif.php"><font size="4" color="#CCCCCC">TARIF</font></a></li>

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
    <?php
include "koneksi.php";
if(isset($_REQUEST['idpelanggan'])){
	$kunci 		= $_REQUEST['idpelanggan'];
	$queryedit	= mysql_query("SELECT * FROM PELANGGAN WHERE idpelanggan='$kunci'");
	$dataedit	= mysql_fetch_array($queryedit);
}
if(isset($_POST['formpengguna'])){
	$idpelanggan 	= $_POST['idpelanggan'];
	$nometer 		= $_POST['nometer'];
	$nama			= $_POST['nama'];
	$alamat			= $_POST['alamat'];
	$telepon		= $_POST['telepon'];
	$idtarif		= $_POST['idtarif'];
	$querycek	= mysql_query("SELECT * FROM PELANGGAN WHERE idpelanggan = '$idpelanggan'");
	$jlhdata	= mysql_num_rows($querycek);
	if($jlhdata>0){
		$query		= mysql_query("UPDATE PELANGGAN SET nometer='$nometer',nama='$nama',alamat='$alamat',telepon='$telepon',idtarif='$idtarif' WHERE idpelanggan='$idpelanggan'");	
		echo "<script>alert('Data Pelanggan berhasil di ubah!');</script>";
		header("location:index.php");
    }else{
		echo "<script>alert('Data Pelanggan tidak ditemukan!');history.back();</script>";		
	}
}

if(isset($_GET['search'])){
	$kunci = $_GET['search'];
	$querytampil 	= mysql_query("SELECT * FROM PELANGGAN WHERE idpelanggan like '%$kunci%' or nama like '%$kunci%' or alamat like '%$kunci%' ORDER BY nama ASC");
}else{
	$kunci = "";
	$querytampil 	= mysql_query("SELECT * FROM PELANGGAN ORDER BY nama ASC");
}
$jlhdatapelanggan	= mysql_num_rows($querytampil);
?>
             
    <br><div class="container">


<div id="form" class="panel panel-default col-lg-12">
            <div class="panel-heading">
    			<h1 class="panel-title">Form Edit:</h1>
    		</div>
    		<div class="panel-body">
            	<form id="formdata" method="post" action="#" class="form-horizontal">
                <label class="control-label" for="idpelanggan">ID Pelanggan:</label>
                <input type="text" id="idpelanggan" name="idpelanggan" class="form-control" placeholder="ID Pelanggan" value="<?php echo isset($dataedit['idpelanggan'])?$dataedit['idpelanggan']:""; ?>" readonly>
                <label class="control-label" for="nometer">No. Meter:</label>
                <input type="text" id="nometer" name="nometer" class="form-control" placeholder="No Meter" required value="<?php echo isset($dataedit['nometer'])?$dataedit['nometer']:""; ?>" autofocus>
                <label class="control-label" for="nama">Nama Pelanggan:</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Lengkap" required value="<?php echo isset($dataedit['nama'])?$dataedit['nama']:""; ?>">
                <label class="control-label" for="alamat">Alamat Pelanggan:</label>
                <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat Lengkap"><?php echo isset($dataedit['alamat'])?$dataedit['alamat']:""; ?></textarea>
                <label class="control-label" for="telepon">No. Telepone:</label>
                <input type="telp" id="telepon" name="telepon" class="form-control" placeholder="Telephone" value="<?php echo isset($dataedit['telepon'])?$dataedit['telepon']:""; ?>">
        		<label class="control-label" for="status">Keterangan:</label>
                <select id="idtarif" name="idtarif" class="form-control dropdown-toggle">
                	<option value="" class="dropdown-header">-Pilih IDTarif-</option>
                    <option value="<?php echo isset($dataedit['idtarif'])?$dataedit['idtarif']:""; ?>" selected><?php echo isset($dataedit['idtarif'])?$dataedit['idtarif']:""; ?></option>
                <?php
				$querytarif = mysql_query("SELECT * FROM TARIF");
				$jlhdatatarif = mysql_num_rows($querytarif);
				if($jlhdatatarif >0 ){
				while($datatarif = mysql_fetch_array($querytarif)){
				?>
                <option value="<?php echo $datatarif['idtarif']; ?>"><?php echo $datatarif['idtarif']; ?></option>
                <?php } }?>
                </select>
                <input type="hidden" id="formpengguna" name="formpengguna" value="formpengguna">
        		<div class="panel-footer">
                <button id="simpan" type="submit" class="btn btn-info" data-loading-text="Loading...">Simpan</button>
                <button id="batal" type="reset" class="btn btn-warning" data-loading-text="Loading..." onClick="location.href='index.php';" style="float:right;">Batal</button>
                </div>
                </form>
        	</div></div>


      </div>
      <div class="container">
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div>     </div>
</div><br>
</body>
</html>