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
        <a class="judul"><img src="images/headerkasir.jpg" height="170px"></a>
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
    
             
    <br><div class="container">
         <div class="panel panel-success">
            <div class="panel-heading">
               <h1 class="panel-title">Data Tarif</h1>
            </div>
            <div class="panel-body">
               <form>
                  <div class="form-group">
                     <label for="varchar"><button data-toggle="modal" data-target="#myModal" class="btn btn-info btn-sm"><span class="glyphicon glyphicon-plus"></span><a href="tambahtarif.php">Tambah Tarif</a></button>
<br/></label>
                     
                     
                      <table class="table table-striped ">
				<tr>
					<th>idtarif</th>
					<th>daya</th> 
					<th>tarif</th>
					<th>status</th>
				
                    <th colspan='2'><center>Opsi</center></th>
				</tr><?php
include("koneksi.php");
?>
	<?php
$query=mysql_query("SELECT * FROM tarif");
while($b=mysql_fetch_array($query)){
?>
		<tr>
		<td><?php echo $b['idtarif'] ?></td>
			<td><?php echo $b['daya'] ?></td>
			<td><?php echo $b['tarif'] ?></td>
			<td><?php echo $b['status'] ?></td>

			
			
           
<td><center><a href="hapustarif.php?idtarif=<?php echo $b['idtarif']; ?>" class="btn btn-sm btn-primary" onClick="return confirm('Yakin Anda akan menghapus data ini?');"><span class="glyphicon glyphicon-remove" title="Hapus" alt="Hapus"></span> Hapus</a></center></td><td><center><a href="edittarif.php?idtarif=<?php echo $b['idtarif']; ?>" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-edit" title="Edit" alt="Edit"></span> Edit</a></center></td>
                            </td>


		
		</tr>	
  
		<?php 
	}
	?>
</table>

					
        
                     
            </div>
         </div>
      </div>
    <div class="footer">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&copy; 2017.Fikri Hanif [SMK NEGERI 9 MEDAN]
        <lol >
    </div>
</div><br>
</body>
</html>