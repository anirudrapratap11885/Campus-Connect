<?php
include "../database_conn.php";
if(isset($_POST['attendance_id'])&&isset($_POST['status'])){
    $attendance_id=$_POST['attendance_id'];
    $status=$_POST['status'];
    $stmt_update=$conn->prepare('update attendance 
                    set status=?
                    where attendance_id=?');
    if($stmt_update->execute([$status,$attendance_id])){
          $data=[ "success"=>true];
          echo json_encode($data);
    }
    else{
        $data=[ "success"=>false];
        echo json_encode($data);
    }

}
?>