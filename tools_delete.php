<?php
    include 'connectdb.php';
    $tls_id = $_GET['tls_id'];
    $sql = "delete from tools where tls_id='$tls_id'";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo 'ลบแล้ว ';
        echo '<a href="tools_list.php">กลับ</a>';
    }else{
        echo 'ลบไม่ได้';
    }
    mysqli_close($conn);
?>