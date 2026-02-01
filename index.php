
<?php
session_start();

if( isset($_SESSION['akses']) )
{
	header('location:'.$_SESSION['akses']);
	exit();
}

$error = '';
if( isset($_SESSION['error']) ) {

 	$error = $_SESSION['error']; 

 	unset($_SESSION['error']);
} ?>

<?php echo $error;?><br />

<head>

<link href="style1.css" rel="stylesheet" type="text/css" > 
</head>
<body background="img/background.jpg">


      <div class="header">

        <div class="header_isi">
        

          <div class="gambar">

            <form action="check-login.php" method="post">
              <img src="img/logoku.jpg" ><br /><br />

              <input type="text" name="usernamemu" placeholder="Username" class="login_regis">     <br />
              <input type="password" name="passwordmu" placeholder="Password" class="login_regis"> <br />

            <div class="chexbox">
              <input type="checkbox" name="chek" > Remember me <br />
            </div>

              <input type="Submit" name="login" value="LOGIN" class="tombol_login">
            </form>

        </div>

      </div>

      <div class="copyright">
        CopyRight&copy 2017 | Design By:F1_Sell <a href="#"> Code User </a> | City : Medan Amplas.
      </div>
    </div> 
	