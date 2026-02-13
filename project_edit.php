<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>php-id-w10-project-edit</title>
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
                <h4>แก้ไขข้อมูลโครงงาน</h4>    
                <?php
                    include 'connectdb.php';
                    if(isset($_GET['submit'])){
                        $prj_id      = $_GET['prj_id'];
                        $prj_name_th = $_GET['prj_name_th'];
                        $prj_name_en = $_GET['prj_name_en'];
                        $prj_stt_id  = $_GET['prj_stt_id'];
                        $prj_ppt_id  = $_GET['prj_ppt_id'];
                        $prj_lct_id  = $_GET['prj_lct_id'];
                        $tools       = isset($_GET['tools']) ? $_GET['tools'] : array();
                        $student     = isset($_GET['student']) ? $_GET['student'] : array();

                        $sql = "update project set prj_name_th='$prj_name_th', prj_name_en='$prj_name_en', prj_stt_id='$prj_stt_id', prj_ppt_id='$prj_ppt_id', prj_lct_id='$prj_lct_id' where prj_id='$prj_id'";
                        mysqli_query($conn,$sql);
                        
                        // Update tools
                        $sql_del_tools = "delete from project_tools where pjt_prj_id='$prj_id'";
                        mysqli_query($conn, $sql_del_tools);
                        foreach($tools as $tls){
                            $sql_ins_tools = "insert into project_tools (pjt_prj_id,pjt_tls_id) values ('$prj_id','$tls')";
                            mysqli_query($conn,$sql_ins_tools);
                        }

                        // Update students
                        $sql_del_student = "delete from project_student where pjs_prj_id='$prj_id'";
                        mysqli_query($conn, $sql_del_student);
                         foreach($student as $stds){
                            $sql_ins_student = "insert into project_student (pjs_prj_id,pjs_std_id) values ('$prj_id','$stds')";
                            mysqli_query($conn,$sql_ins_student);
                        }

                        mysqli_close($conn);
                        echo "แก้ไขข้อมูลโครงงาน $prj_name_th เรียบร้อยแล้ว<br>";
                        echo '<a href="project_list.php">แสดงโครงงานทั้งหมด</a>';
                    }else{
                        $fprj_id = $_REQUEST['prj_id'];
                        $sql =  "SELECT * FROM project where prj_id='$fprj_id'";
                        $result = mysqli_query($conn,$sql);
                        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                        
                        $fprj_name_th = $row['prj_name_th'];
                        $fprj_name_en = $row['prj_name_en'];
                        $fprj_stt_id = $row['prj_stt_id'];
                        $fprj_ppt_id = $row['prj_ppt_id'];
                        $fprj_lct_id = $row['prj_lct_id'];
                        
                        mysqli_free_result($result);
                        
                        // Get selected tools
                        $selected_tools = array();
                        $sql_tools = "SELECT pjt_tls_id FROM project_tools WHERE pjt_prj_id='$fprj_id'";
                        $result_tools = mysqli_query($conn, $sql_tools);
                        while($row_tools = mysqli_fetch_assoc($result_tools)){
                            $selected_tools[] = $row_tools['pjt_tls_id'];
                        }
                        
                        // Get selected students
                        $selected_students = array();
                        $sql_students = "SELECT pjs_std_id FROM project_student WHERE pjs_prj_id='$fprj_id'";
                        $result_students = mysqli_query($conn, $sql_students);
                        while($row_students = mysqli_fetch_assoc($result_students)){
                            $selected_students[] = $row_students['pjs_std_id'];
                        }
                ?>
                    <form class="form-horizontal" role="form" name="project_edit" action="<?php echo $_SERVER['PHP_SELF']?>">
                        <input type="hidden" name="prj_id" id="prj_id" value="<?php echo "$fprj_id";?>">
                        
                        <div class="form-group">
                            <label for="prj_name_th" class="col-md-2 col-lg-2 control-label">ชื่อโครงงาน(ภาษาไทย)</label>
                            <div class="col-md-10 col-lg-10"> 
                                <textarea name="prj_name_th" rows="5" id="prj_name_th" class="form-control"><?php echo "$fprj_name_th";?></textarea>
                            </div>    
                        </div> 
                        <br>   
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อโครงงาน(ภาษาอังกฤษ)</label>
                            <div class="col-md-10 col-lg-10">
                            <textarea name="prj_name_en" rows="5" id="prj_name_en" class="form-control"><?php echo "$fprj_name_en";?></textarea>
                            </div>    
                        </div>

                        <div class="form-group">
                            <label for="prj_stt_id" class="col-md-2 col-lg-2 control-label">สถานะโครงงาน</label>
                            <div class="col-md-10 col-lg-10">
                                <select name="prj_stt_id" id="prj_stt_id" class="form-control">
                                <?php
                                    $sql =  'SELECT * FROM project_status order by pst_id';
                                    $result = mysqli_query($conn,$sql);
                                    while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                        $selected = ($row['pst_id'] == $fprj_stt_id) ? 'selected' : '';
                                        echo '<option value="' . $row['pst_id'] . '" ' . $selected . '>' . $row['pst_name'] . '</option>';
                                    }
                                    mysqli_free_result($result);
                                ?>
                                </select>
                            </div>    
                        </div>

                        <div class="form-group">
                            <label for="prj_ppt_id" class="col-md-2 col-lg-2 control-label">ประเภท</label>
                            <div class="col-md-10 col-lg-10">
                                <select name="prj_ppt_id" id="prj_ppt_id" class="form-control">
                                <?php
                                    $sql =  'SELECT * FROM project_type order by ptt_id';
                                    $result = mysqli_query($conn,$sql);
                                    while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                        $selected = ($row['ptt_id'] == $fprj_ppt_id) ? 'selected' : '';
                                        echo '<option value="' . $row['ptt_id'] . '" ' . $selected . '>' . $row['ptt_name'] . '</option>';
                                    }
                                    mysqli_free_result($result);
                                ?>
                                </select>
                            </div>    
                        </div> 

                        <div class="form-group">
                             <label class="col-md-2 col-lg-2 control-label">เครื่องมือ</label>
                            <div class="col-md-10 col-lg-10">        
                            <?php 
                                $sql =  'SELECT * FROM tools ';
                                $result = mysqli_query($conn,$sql);
                                while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                    $tid = 'tools['.$row['tls_id'].']';
                                    $checked = in_array($row['tls_id'], $selected_tools) ? 'checked' : '';
                                    echo '<input type ="checkbox" name="'.$tid.'"';
                                    echo 'id="'.$tid . '" ' . $checked . ' ' ;
                                    echo 'value="'.$row['tls_id'].'" class="form-control-lg">';
                                    echo '<label for="'.$tid.'"> '.$row['tls_name'];
                                    echo ' </label>';
                                }
                                mysqli_free_result($result);
                            ?>
                            </div>
                        </div>
                    
                        <div class="form-group">
                            <label for="prj_lct_id" class="col-md-2 col-lg-2 control-label">อาจารย์ที่ปรึกษา</label>
                            <div class="col-md-10 col-lg-10">
                                <select name="prj_lct_id" id="prj_lct_id" class="form-control">
                                <?php
                                    $sql =  'SELECT * FROM lecturer_detail';
                                    $result = mysqli_query($conn,$sql);
                                    while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                        $selected = ($row['lct_id'] == $fprj_lct_id) ? 'selected' : '';
                                        echo '<option value="' . $row['lct_id'] . '" ' . $selected . '>';
                                        echo $row['lct_fname'] . '' . $row['lct_lname'];
                                        echo '</option>';
                                    }
                                    mysqli_free_result($result);
                                ?>
                                </select>
                            </div>    
                        </div>

                        <div class="form-group">
                          <label class="col-md-2 col-lg-2 control-label">นักศึกษา</label>
                          <div class="col-md-10 col-lg-10">
                          <?php 
                                $sql =  'SELECT * FROM student ';
                                $result = mysqli_query($conn,$sql);
                                while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) != NULL) {
                                    $tid = 'student['.$row['std_id'].']';
                                    $checked = in_array($row['std_id'], $selected_students) ? 'checked' : '';
                                    echo '<input type ="checkbox" name="'.$tid.'"';
                                    echo 'id="'.$tid . '" ' . $checked . ' ' ;
                                    echo 'value="'.$row['std_id'].'"  class="form-control-lg">';
                                    echo '<label for="'.$tid.'">'.$row['std_fname'].$row['std_lname']; 
                                    echo '</label>';
                                }
                                mysqli_free_result($result);
                                mysqli_close($conn);
                            ?>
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
