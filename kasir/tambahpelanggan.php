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

                     
<?php
include "koneksi.php";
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
		echo "<script>alert('Data tarif : ".$idpelanggan." sudah ada !');history.back();</script>";
    }else{
		$query		= mysql_query("INSERT INTO PELANGGAN VALUES('$idpelanggan','$nometer','$nama','$alamat','$telepon','$idtarif')");	
		echo "<script>alert('Data Pelanggan berhasil disimpan!');</script>";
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

            <div id="form" class="panel panel-default col-lg-12">
            <div class="panel-heading">
    			<h1 class="panel-title">Form Input:</h1>
    		</div>
    		<div class="panel-body">
            	<form id="formdata" method="post" target="_self" class="form-horizontal">
                <label class="control-label" for="idpelanggan">ID Pelanggan:</label>
                <input type="text" id="idpelanggan" name="idpelanggan" class="form-control" value="" placeholder="ID Pelanggan" required autofocus>
                <label class="control-label" for="nometer">No. Meter:</label>
                <input type="text" id="nometer" name="nometer" class="form-control" value="" placeholder="No Meter" required>
                <label class="control-label" for="nama">Nama Pelanggan:</label>
                <input type="text" id="nama" name="nama" class="form-control" value="" placeholder="Nama Lengkap" required>
                <label class="control-label" for="alamat">Alamat Pelanggan:</label>
                <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat Lengkap"></textarea>
                <label class="control-label" for="telepon">No. Telepone:</label>
                <input type="telp" id="telepon" name="telepon" class="form-control" value="" placeholder="Telephone">
        		<label class="control-label" for="status">Keterangan:</label>
                <select id="idtarif" name="idtarif" class="form-control dropdown-toggle">
                	<option value="" class="dropdown-header">-Pilih IDTarif-</option>
                <?php
				include "koneksi.php";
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
                <button id="batal" type="reset" class="btn btn-warning" data-loading-text="Loading..." style="float:right">Batal</button>
                </div>
                </form>
        	</div>
       

					
        
                     
            </div>
         </div>
      </div><div class="container">
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div></div>
</div><br>
</body>
</html>