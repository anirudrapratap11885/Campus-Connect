<?php

include "../../database_conn.php";

if(
    isset($_POST['course_id']) &&
    isset($_POST['stream_id']) &&
    isset($_POST['semester_id'])
){

    $cou_id = $_POST['course_id'];
    $str_id = $_POST['stream_id'];
    $seme_id = $_POST['semester_id'];

    $stmt = $conn->prepare("
        SELECT section_id, section_name
        FROM sections
        WHERE course_id = ?
        AND stream_id = ?
        AND semester_id = ?
        AND status = 'Active'
        ORDER BY section_name
    ");

    $stmt->execute([
        $cou_id,
        $str_id,
        $seme_id
    ]);

    echo '<option value="">-- Select Section --</option>';

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

        echo '<option value="' . $row['section_id'] . '">'
            . htmlspecialchars($row['section_name'])
            . '</option>';

    }

}
?>