<?php
    include 'connectdb.php';
    $ttl_id = $_GET['ttl_id'];
    $sql = "delete from title where ttl_id='$ttl_id'";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo 'ลบแล้ว ';
        echo '<a href="title_list.php">กลับ</a>';
    }else{
        echo 'ลบไม่ได้';
    }
    mysqli_close($conn);
?>