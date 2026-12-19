<?php
include "../../database_conn.php";
 if(isset($_POST['course_id'])){
    $c_id=$_POST['course_id'];
    $stmt=$conn->prepare('select * from  streams where course_id=?');
    $stmt->execute([$c_id]);
    
     echo '<option value="">-- Select Stream --</option>';
     while($row=$stmt->fetch(PDO:: FETCH_ASSOC)){
        echo '<option value="'.$row['stream_id'].'">'.$row['stream_name'].'</option>';
    }
 }
?>