<?php

include "../../database_conn.php";

if(
    isset($_POST['course_id']) &&
    isset($_POST['stream_id']) &&
    isset($_POST['semester_id'])
){

    $cour_id = $_POST['course_id'];
    $stre_id = $_POST['stream_id'];
    $semes_id = $_POST['semester_id'];

    $stmt = $conn->prepare("
        SELECT subject_id, subject_name
        FROM subjects
        WHERE course_id = ?
        AND stream_id = ?
        AND semester_id = ?
        AND status = 'Active'
        ORDER BY subject_name
    ");

    $stmt->execute([
        $cour_id,
        $stre_id,
        $semes_id
    ]);

    echo '<option value="">-- Select Subject --</option>';

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

        echo '<option value="' . $row['subject_id'] . '">'
            . htmlspecialchars($row['subject_name'])
            . '</option>';

    }

}
?>