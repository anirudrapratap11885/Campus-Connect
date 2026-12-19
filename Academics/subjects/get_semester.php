

<?php

include "../../database_conn.php";

if(isset($_POST['course_id'])){

    $c_id = $_POST['course_id'];

    $sem_stmt = $conn->prepare("
        SELECT *
        FROM semesters
        WHERE course_id = ?
        ORDER BY semester_id
    ");

    $sem_stmt->execute([$c_id]);

    if($sem_stmt->rowCount() > 0){

        echo '<option value="">-- Select Semester --</option>';

        while($row = $sem_stmt->fetch(PDO::FETCH_ASSOC)){

            echo '<option value="'.$row['semester_id'].'">'.$row['semester_name'].'</option>';

        }

    }

}

?>