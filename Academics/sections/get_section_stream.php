<?php

include "../../database_conn.php";

if (isset($_POST['course_id'])) {

    $c1_id = $_POST['course_id'];

    $stmt = $conn->prepare("
        SELECT stream_id, stream_name
        FROM streams
        WHERE course_id = ?
        AND status = 'Active'
        ORDER BY stream_name
    ");

    $stmt->execute([$c1_id]);

    echo '<option value="">-- Select Stream --</option>';

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' . $row['stream_id'] . '">'
            . htmlspecialchars($row['stream_name'])
            . '</option>';

    }
}
?>