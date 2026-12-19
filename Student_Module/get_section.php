<?php

include "../database_conn.php";


if (
    isset($_POST['course_id']) &&
    isset($_POST['stream_id']) &&
    isset($_POST['semester_id'])
) {

    $course_id   = $_POST['course_id'];
    $stream_id   = $_POST['stream_id'];
    $semester_id = $_POST['semester_id'];


    $stmt = $conn->prepare("
        SELECT
            section_id,
            section_name

        FROM sections

        WHERE course_id = ?
        AND stream_id = ?
        AND semester_id = ?

        ORDER BY section_name
    ");


    $stmt->execute([
        $course_id,
        $stream_id,
        $semester_id
    ]);


    echo '<option value="">-- Select Section --</option>';


    while (
        $row =
        $stmt->fetch(PDO::FETCH_ASSOC)
    ) {

        echo '<option value="' .
            $row['section_id'] .
            '">' .
            htmlspecialchars(
                $row['section_name']
            ) .
            '</option>';

    }

}
?>