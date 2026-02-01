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
      
      
      <div class="panel panel-success">
            <div class="panel-heading">
               <h1 class="panel-title">Data Pembayaran</h1>
            </div>
            <div class="panel-body">
               <form>
                  <div class="form-group">
                     <label for="varchar"><button data-toggle="modal" data-target="#myModal" class="btn btn-info btn-sm"><span class="glyphicon glyphicon-plus"></span><a href="tambahpembayaran.php">Tambah Pembayaran</a></button>
<br/></label> 

<?php
include("koneksi.php");
?>
   <table class="table table-striped ">
				<tr>
					<th>ID Pelanggan</th>
					<th>Tgl. Bayar</th> 
					<th>Bulan Bayar</th>
					<th>Tahun Bayar</th>
					<th>Total</th>
				
                    <th><center>Opsi</center></th>
				</tr><?php
include("koneksi.php");
?>
	<?php
$query=mysql_query("SELECT * FROM pembayaran");
while($b=mysql_fetch_array($query)){
?>
		<tr>
		<td><?php echo $b['idpelanggan'] ?></td>
			<td><?php echo $b['tanggal'] ?></td>
			<td><?php echo $b['bulan'] ?></td>
			<td><?php echo $b['tahun'] ?></td>
            <td><?php echo $b['totalbayar'] ?></td>

			
			
           
            
     <td><center><a class="btn btn-sm" href="struk.php?idpelanggan=<?php echo $b['idpelanggan'] ?>" style='text-decoration:none'><span class="glyphicon glyphicon-print">
     </span></a>&nbsp;<a href="hapuspembayaran.php?idpelanggan=<?php echo $b['idpelanggan']; ?>" class="btn btn-sm" onClick="return confirm('Yakin Anda akan menghapus data ini?');"><span class="glyphicon glyphicon-floppy-remove" title="Hapus" alt="Hapus"></span></center></td>
		
		</tr>	
  
		<?php 
	}
	?>
</table>
					
        
                     
            </div>
         </div>

      
      </div>
        
     
      <div class="container">
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div>     </div>
</div><br>
</body>
</html>