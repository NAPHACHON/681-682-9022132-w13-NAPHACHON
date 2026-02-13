<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>php-id-w10-project-status-edit</title>
        <!-- Bootstrap -->
        <link href="bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
        <link href="bootstrap/css/bootstrap-theme.css" rel="stylesheet" type="text/css">
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="bootstrap/js/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="bootstrap/js/bootstrap.min.js"></script>        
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
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <p>Login Area</p>
                </div>  
                <div class="col-sm-12 col-md-9 col-lg-9">
                <h4>แก้ไขข้อมูลสถานะโครงงาน</h4>    
                <?php
                    include 'connectdb.php';
                    if(isset($_GET['submit'])){
                        $pst_id     = $_GET['pst_id'];
                        $pst_name   = $_GET['pst_name'];
                        $sql        = "update project_status set pst_name='$pst_name' where pst_id='$pst_id'";
                        mysqli_query($conn,$sql);
                        mysqli_close($conn);
                        echo "แก้ไขสถานะโครงงาน $pst_name เรียบร้อยแล้ว<br>";
                        echo '<a href="project_status_list.php">แสดงสถานะโครงงานทั้งหมด</a>';
                    }else{
                        $fpst_id = $_REQUEST['pst_id'];
                        $sql =  "SELECT * FROM project_status where pst_id='$fpst_id'";
                        $result = mysqli_query($conn,$sql);
                        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                        $fpst_name = $row['pst_name'];
                        mysqli_free_result($result);
                        mysqli_close($conn);                        
                ?>
                    <form class="form-horizontal" role="form" name="project_status_edit" action="<?php echo $_SERVER['PHP_SELF']?>">
                        <input type="hidden" name="pst_id" id="pst_id" value="<?php echo "$fpst_id";?>">
                        <div class="form-group">
                            <label for="pst_name" class="col-md-2 col-lg-2 control-label">สถานะโครงงาน</label>
                            <div class="col-md-10 col-lg-10">
                                <input type="text" name="pst_name" id="pst_name" class="form-control" value="<?php echo "$fpst_name";?>">
                            </div>    
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-lg-10">
                                <input type="submit" name="submit" value="ตกลง" class="btn btn-default">
                            </div>    
                        </div>
                    </form>
                <?php
                    }
                ?>
                </div>    
            </div>
            <div class="row">
                <address>คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</address>
            </div>
        </div>    
    </body>
</html>
