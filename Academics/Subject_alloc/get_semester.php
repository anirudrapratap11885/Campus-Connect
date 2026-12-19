<?php
include "../../database_conn.php";
 if(isset($_POST['course_id'])){
    $c_id=$_POST['course_id'];
    $stmt=$conn->prepare('select * from  semesters where course_id=?');
    $stmt->execute([$c_id]);
    
     echo '<option value="">-- Select Semester --</option>';
     while($row=$stmt->fetch(PDO:: FETCH_ASSOC)){
        echo '<option value="'.$row['semester_id'].'">'.$row['semester_name'].'</option>';
    }
 }
?>