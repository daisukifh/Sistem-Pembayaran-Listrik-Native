

<html>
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
if(isset($_POST['formtarif'])){
	$idtarif 	= $_POST['idtarif'];
	$daya 		= $_POST['daya'];
	$tarif		= $_POST['tarif'];
	$status		= $_POST['status'];
	$querycek	= mysql_query("SELECT * FROM TARIF WHERE idtarif = '$idtarif'");
	$jlhdata	= mysql_num_rows($querycek);
	if($jlhdata>0){
		echo "<script>alert('Data tarif : ".$idtarif." sudah ada !');history.back();</script>";
    }else{
		$query		= mysql_query("INSERT INTO TARIF VALUES('$idtarif','$daya','$tarif','$status')");	
		echo "<script>alert('Data User berhasil disimpan!');</script>";
	}
}
?>
  <br><div class="container">
        <div id="form" class="panel panel-default col-lg-12">
            <div class="panel-heading">
    			<h1 class="panel-title">Form Input:</h1>
    		</div>
    		<div class="panel-body">
            	<form id="formdata" method="post" target="_self" class="form-horizontal">
                <label class="control-label" for="idtarif">Kode Tarif:</label>
                <input type="text" id="idtarif" name="idtarif" class="form-control" value="" placeholder="Kode Tarif" required autofocus>
                <label class="control-label" for="daya">Daya/Kwh:</label>
                <input type="text" id="daya" name="daya" class="form-control" value="" placeholder="Daya" required>
                <label class="control-label" for="tarif">Tarif Daya:</label>
                <input type="number" min="0" max="100000" id="tarif" name="tarif" class="form-control" value="" placeholder="Rp." required>
        		<label class="control-label" for="status">Keterangan:</label>
                <select id="status" name="status" class="form-control dropdown-toggle">
                	<option value="" class="dropdown-header">-Pilih Status-</option>
                    <option value="Subsidi">Subsidi</option>
                    <option value="Non-Subsidi">Non-Subsidi</option>
                </select>
                <input type="hidden" id="formtarif" name="formtarif" value="formtarif">
        		<div class="panel-footer">
                <button id="simpan" type="submit" class="btn btn-info" data-loading-text="Loading...">Simpan</button>
                <button id="batal" type="reset" class="btn btn-warning" data-loading-text="Loading..." style="float:right;">Batal</button>
                </div>
                </form>
        	</div></div></div>
                   
                            
                     



       <div class="container">              
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div></div>
</div><br>
</body>
</html>