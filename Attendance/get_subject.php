<?php

include "../database_conn.php";
session_start();

if (
    isset($_POST['course_id']) &&
    isset($_POST['stream_id']) &&
    isset($_POST['semester_id']) &&
    isset($_SESSION['user_id']) &&
    isset($_SESSION['role'])
) {

    $course_id   = $_POST['course_id'];
    $stream_id   = $_POST['stream_id'];
    $semester_id = $_POST['semester_id'];

    $user_id = $_SESSION['user_id'];
    $role    = $_SESSION['role'];


    // ============================
    // FACULTY
    // ============================

    if ($role == 'faculty') {

        $stmt = $conn->prepare("
            SELECT DISTINCT
                sub.subject_id,
                sub.subject_name

            FROM subjects sub

            INNER JOIN subject_allocation sub_alloc
                ON sub.subject_id = sub_alloc.subject_id

            WHERE sub.course_id = ?
            AND sub.stream_id = ?
            AND sub.semester_id = ?
            AND sub_alloc.user_id = ?

            ORDER BY sub.subject_name
        ");

        $stmt->execute([
            $course_id,
            $stream_id,
            $semester_id,
            $user_id
        ]);
    }


    // ============================
    // ADMIN / SUPER ADMIN
    // ============================

    else if ($role == 'admin' || $role == 'super_admin') {

        $stmt = $conn->prepare("
            SELECT
                subject_id,
                subject_name

            FROM subjects

            WHERE course_id = ?
            AND stream_id = ?
            AND semester_id = ?

            ORDER BY subject_name
        ");

        $stmt->execute([
            $course_id,
            $stream_id,
            $semester_id
        ]);
    }


    // ============================
    // INVALID ROLE
    // ============================

    else {

        exit("Unauthorized");
    }


    // ============================
    // DISPLAY SUBJECTS
    // ============================

    echo '<option value="">-- Select Subject --</option>';

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' .
            $row['subject_id'] .
            '">' .
            htmlspecialchars($row['subject_name']) .
            '</option>';
    }
}

?>