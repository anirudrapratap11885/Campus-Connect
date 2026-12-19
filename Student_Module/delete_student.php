<?php

include "../database_conn.php";


if (isset($_GET['id'])) {

    $student_id = $_GET['id'];


    $stmt = $conn->prepare("
        DELETE FROM students
        WHERE student_id = ?
    ");


    if ($stmt->execute([
        $student_id
    ])) {

        echo "<script>

            alert('Student Deleted Successfully');

            window.location.href =
                '../../dashboard.php?page=view_student';

        </script>";

        exit();

    }

}
?>