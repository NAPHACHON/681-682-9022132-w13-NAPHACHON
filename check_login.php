<?php
	session_start();
    include 'connectdb.php';
	$strSQL = "SELECT * FROM users WHERE usr_email = '"
    .mysqli_real_escape_string($conn,$_POST['txtUsername'])."' and usr_pwd = '"
    .md5(mysqli_real_escape_string($conn,$_POST['txtPassword']))."'";
    
	$objQuery = mysqli_query($conn,$strSQL);
	$objResult = mysqli_fetch_array($objQuery, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>php-id-w10</title>
        <!-- Bootstrap -->
        <link href="bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
        <link href="bootstrap/css/bootstrap-theme.css" rel="stylesheet" type="text/css">
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="bootstrap/js/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="bootstrap/js/bootstrap.min.js"></script>        
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
            <script src="bootstrap/js/html5shiv.min.js"></script>
            <script src="bootstrap/js/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>        
        <div class="container">
            <div class="row"> 
                <div class="jumbotron" style="background-color: cornflowerblue;">
                    <?php include 'topbanner.php';?>
                </div>
            </div>
            <div class="row">
                <?php include 'menu.php';?>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-9 col-lg-9">
                <?php
	if(!$objResult)
	{
			echo "Username and Password Incorrect!";
	}
	else
	{
        echo $strSQL;
			$_SESSION["usr_id"]  = $objResult["usr_id"];
			$_SESSION["usr_right"]  = $objResult["usr_right"];
            $_SESSION["usr_email"] = $objResult["usr_email"];
        echo $_SESSION["usr_id"].$_SESSION["usr_email"].$_SESSION["usr_right"];

			session_write_close();
	}
    if($_SESSION["usr_right"] != "ADMIN")
    {        
        header("location:index.php");
    }else{
        echo "<strong>".$_SESSION["usr_email"]."</strong>";
    }
	mysqli_close($conn);
?>
                </div>    
            </div>
            <div class="row">
                <address>คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</address>
            </div>
        </div>    
    </body>
</html>