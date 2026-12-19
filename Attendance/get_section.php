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


    // =====================================
    // FACULTY
    // =====================================

    if ($role == 'faculty') {

        $stmt = $conn->prepare("
            SELECT DISTINCT
                sec.section_id,
                sec.section_name

            FROM sections sec

            INNER JOIN subject_allocation sa
                ON sec.section_id = sa.section_id

            WHERE sec.course_id = ?
            AND sec.stream_id = ?
            AND sec.semester_id = ?

            AND sa.course_id = ?
            AND sa.stream_id = ?
            AND sa.semester_id = ?

            AND sa.user_id = ?

            ORDER BY sec.section_name
        ");

        $stmt->execute([
            $course_id,
            $stream_id,
            $semester_id,

            $course_id,
            $stream_id,
            $semester_id,

            $user_id
        ]);
    }


    // =====================================
    // ADMIN / SUPER ADMIN
    // =====================================

    else if ($role == 'admin' || $role == 'super_admin') {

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
    }


    // =====================================
    // INVALID ROLE
    // =====================================

    else {

        exit("Unauthorized");
    }


    // =====================================
    // DISPLAY SECTIONS
    // =====================================

    echo '<option value="">-- Select Section --</option>';


    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' .
            $row['section_id'] .
            '">' .
            htmlspecialchars($row['section_name']) .
            '</option>';
    }

}

?>