<?php

include "../database_conn.php";
session_start();

try {

    if (
        isset($_POST['stream_id']) &&
        isset($_POST['course_id']) &&
        isset($_POST['semester_id']) &&
        isset($_POST['section_id']) &&
        isset($_POST['subject_id']) &&
        isset($_SESSION['user_id']) &&
        isset($_SESSION['role'])
    ) {

        $stream   = $_POST['stream_id'];
        $course   = $_POST['course_id'];
        $semester = $_POST['semester_id'];
        $section  = $_POST['section_id'];
        $subject  = $_POST['subject_id'];

        $user_id = $_SESSION['user_id'];
        $role    = $_SESSION['role'];


        // ==========================================
        // FACULTY
        // ==========================================

        if ($role == 'faculty') {

            $stmt_faculty = $conn->prepare("

                SELECT
                    u.user_id,
                    salloc.allocation_id,
                    u.full_name

                FROM subject_allocation AS salloc

                INNER JOIN users AS u
                    ON salloc.user_id = u.user_id

                WHERE salloc.course_id = ?
                AND salloc.stream_id = ?
                AND salloc.semester_id = ?
                AND salloc.section_id = ?
                AND salloc.subject_id = ?

                AND salloc.user_id = ?

                AND u.role = 'faculty'

            ");

            $stmt_faculty->execute([
                $course,
                $stream,
                $semester,
                $section,
                $subject,
                $user_id
            ]);


            $row = $stmt_faculty->fetch(PDO::FETCH_ASSOC);


            if ($row) {

                /*
                 * Faculty is automatically selected.
                 * No other faculty is shown.
                 */

                echo '<option value="' .
                    htmlspecialchars($row['allocation_id']) .
                    '" selected>' .
                    htmlspecialchars($row['full_name']) .
                    '</option>';

            } else {

                echo '<option value="">-- No Allocation Found --</option>';

            }
        }


        // ==========================================
        // ADMIN / SUPER ADMIN
        // ==========================================

        else if ($role == 'admin' || $role == 'super_admin') {

            $stmt_faculty = $conn->prepare("

                SELECT
                    u.user_id,
                    salloc.allocation_id,
                    u.full_name

                FROM subject_allocation AS salloc

                INNER JOIN users AS u
                    ON salloc.user_id = u.user_id

                WHERE salloc.course_id = ?
                AND salloc.stream_id = ?
                AND salloc.semester_id = ?
                AND salloc.section_id = ?
                AND salloc.subject_id = ?

                AND u.role = 'faculty'

                ORDER BY u.full_name

            ");

            $stmt_faculty->execute([
                $course,
                $stream,
                $semester,
                $section,
                $subject
            ]);


            echo '<option value="">-- Select Faculty --</option>';


            while ($row = $stmt_faculty->fetch(PDO::FETCH_ASSOC)) {

                echo '<option value="' .
                    htmlspecialchars($row['allocation_id']) .
                    '">' .
                    htmlspecialchars($row['full_name']) .
                    '</option>';

            }
        }


        // ==========================================
        // INVALID ROLE
        // ==========================================

        else {

            echo '<option value="">Unauthorized</option>';
        }
    }

}
catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

?>