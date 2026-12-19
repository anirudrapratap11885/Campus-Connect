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
                st.stream_id,
                st.stream_name

            FROM streams st

            INNER JOIN subject_allocation sa
                ON st.stream_id = sa.stream_id

            WHERE st.course_id = ?
            AND st.status = 'Active'
            AND sa.course_id = ?
            AND sa.user_id = ?

            ORDER BY st.stream_name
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
                stream_id,
                stream_name

            FROM streams

            WHERE course_id = ?
            AND status = 'Active'

            ORDER BY stream_name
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
    // DISPLAY STREAMS
    // =====================================

    echo '<option value="">-- Select Stream --</option>';

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' .
            $row['stream_id'] .
            '">' .
            htmlspecialchars($row['stream_name']) .
            '</option>';
    }
}

?>