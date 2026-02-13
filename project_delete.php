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
        <?php
            include 'connectdb.php';
            $prj_id = $_GET['prj_id'];
            
            // Delete related records first
            $sql_tools = "delete from project_tools where pjt_prj_id='$prj_id'";
            mysqli_query($conn, $sql_tools);
            
            $sql_student = "delete from project_student where pjs_prj_id='$prj_id'";
            mysqli_query($conn, $sql_student);
            
            // Delete project
            $sql = "delete from project where prj_id='$prj_id'";
            $result = mysqli_query($conn,$sql);
            
            if($result){
                echo 'ลบโครงงานเรียบร้อยแล้ว ';
                echo '<a href="project_list.php">กลับ</a>';
            }else{
                echo 'ลบไม่ได้';
            }
            mysqli_close($conn);
        ?>
    </body>
</html>
