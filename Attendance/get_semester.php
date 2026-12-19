<?php

include "../database_conn.php";
session_start();

if (
    isset($_POST['course_id']) &&
    isset($_SESSION['user_id']) &&
    isset($_SESSION['role'])
) {

    $course_id = $_POST['course_id'];

    $user_id = $_SESSION['user_id'];
    $role    = $_SESSION['role'];


    // =====================================
    // FACULTY
    // =====================================

    if ($role == 'faculty') {

        $stmt = $conn->prepare("
            SELECT DISTINCT
                sem.semester_id,
                sem.semester_name

            FROM semesters sem

            INNER JOIN subject_allocation sa
                ON sem.semester_id = sa.semester_id

            WHERE sem.course_id = ?
            AND sa.course_id = ?
            AND sa.user_id = ?

            ORDER BY sem.semester_id
        ");

        $stmt->execute([
            $course_id,
            $course_id,
            $user_id
        ]);
    }


    // =====================================
    // ADMIN / SUPER ADMIN
    // =====================================

    else if ($role == 'admin' || $role == 'super_admin') {

        $stmt = $conn->prepare("
            SELECT
                semester_id,
                semester_name

            FROM semesters

            WHERE course_id = ?

            ORDER BY semester_id
        ");

        $stmt->execute([
            $course_id
        ]);
    }


    // =====================================
    // INVALID ROLE
    // =====================================

    else {

        exit("Unauthorized");
    }


    // =====================================
    // DISPLAY SEMESTERS
    // =====================================

    echo '<option value="">-- Select Semester --</option>';

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' .
            $row['semester_id'] .
            '">' .
            htmlspecialchars($row['semester_name']) .
            '</option>';
    }
}

?>