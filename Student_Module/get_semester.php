<?php

include "../database_conn.php";

if (isset($_POST['course_id'])) {

    $cour = $_POST['course_id'];

    $stmt = $conn->prepare("
        SELECT
            semester_id,
            semester_name
        FROM semesters
        WHERE course_id = ?
        ORDER BY semester_id
    ");

    $stmt->execute([
        $cour
    ]);


    echo '<option value="">-- Select Semester --</option>';


    while (
        $row =
        $stmt->fetch(PDO::FETCH_ASSOC)
    ) {

        echo '<option value="' .
            $row['semester_id'] .
            '">' .
            htmlspecialchars(
                $row['semester_name']
            ) .
            '</option>';

    }

}
?>