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
                <h4>เพิ่มข้อมูลนักศึกษา</h4>    
                <?php
                    if(isset($_GET['submit'])){
                        $std_sid = $_GET['std_sid'];
                        $std_fname = $_GET['std_fname'];
                        $std_lname = $_GET['std_lname'];
                        $std_ttl_id = $_GET['std_ttl_id'];
                        $std_prg_id = $_GET['std_prg_id'];
                        $sql = "insert into student (std_sid, std_fname, std_lname, std_ttl_id, std_prg_id) values ('$std_sid', '$std_fname', '$std_lname', '$std_ttl_id', '$std_prg_id')";
                        include 'connectdb.php';
                        mysqli_query($conn,$sql);
                        mysqli_close($conn);
                        echo "เพิ่มข้อมูลนักศึกษา $std_fname $std_lname เรียบร้อยแล้ว<br>";
                        echo '<a href="student_list.php">แสดงข้อมูลนักศึกษาทั้งหมด</a>';
                    }else{
                ?>
                    <form class="form-horizontal" role="form" name="student_add" action="<?php echo $_SERVER['PHP_SELF']?>">
                        <div class="form-group">
                            <label for="std_sid" class="col-md-2 col-lg-2 control-label">รหัสนักศึกษา</label>
                            <div class="col-md-10 col-lg-10">
                                <input type="text" name="std_sid" id="std_sid" class="form-control">
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="std_ttl_id" class="col-md-2 col-lg-2 control-label">คำนำหน้าชื่อ</label>
                            <div class="col-md-10 col-lg-10">
                                <select name="std_ttl_id" id="std_ttl_id" class="form-control">
                                <?php
                                    include 'connectdb.php';
                                    $sql =  'SELECT * FROM title order by ttl_id';
                                    $result = mysqli_query($conn,$sql);
                                    while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                        echo '<option value="' . $row['ttl_id'] . '">' . $row['ttl_name'] . '</option>';
                                    }
                                    mysqli_free_result($result);
                                    // Keep connection open for next query
                                ?>
                                </select>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="std_fname" class="col-md-2 col-lg-2 control-label">ชื่อ</label>
                            <div class="col-md-10 col-lg-10">
                                <input type="text" name="std_fname" id="std_fname" class="form-control">
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="std_lname" class="col-md-2 col-lg-2 control-label">นามสกุล</label>
                            <div class="col-md-10 col-lg-10">
                                <input type="text" name="std_lname" id="std_lname" class="form-control">
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="std_prg_id" class="col-md-2 col-lg-2 control-label">สาขาวิชา</label>
                            <div class="col-md-10 col-lg-10">
                                <select name="std_prg_id" id="std_prg_id" class="form-control">
                                <?php
                                    $sql =  'SELECT * FROM program order by prg_id';
                                    $result = mysqli_query($conn,$sql);
                                    while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                        echo '<option value="' . $row['prg_id'] . '">' . $row['prg_name'] . '</option>';
                                    }
                                    mysqli_free_result($result);
                                    mysqli_close($conn);
                                ?>
                                </select>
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
