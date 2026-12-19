<?php

include "database_conn.php";

header('Content-Type: application/json');

session_start();

$user_id = $_SESSION['user_id'];


if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'super_admin') {

    $stmt_status = $conn->prepare(
        'SELECT
            coalesce(SUM(IF(at.status = ?, 1, 0)),0) AS present,
            coalesce(SUM(IF(at.status = ?, 1, 0)),0)AS absent
         
         FROM attendance at where at.attendance_date=CURDATE()'
    );

    $stmt_status->execute([
        'Present',
        'Absent'
    ]);

}


else {

    $stmt_status = $conn->prepare(
        'SELECT
            coalesce(SUM(IF(at.status = ?, 1, 0)),0) AS present,
            coalesce(SUM(IF(at.status = ?, 1, 0)),0)AS absent
         
         FROM attendance at

         INNER JOIN subject_allocation sa
         ON at.allocation_id = sa.allocation_id

         WHERE sa.user_id = ? and at.attendance_date=CURDATE()'
    );

    $stmt_status->execute([
        'Present',
        'Absent',
        $user_id
    ]);

}


if ($stmt_status->rowCount() == 0) {

    echo json_encode([
        'success' => false,
        'message' => 'data not found'
    ]);

    exit();
}


$status = $stmt_status->fetchAll(PDO::FETCH_ASSOC);


echo json_encode([
    'success' => true,
    'status' => $status
]);

?>