<?php

include "../../database_conn.php";

if (isset($_POST['stream_id'])) {

    $stream_id = $_POST['stream_id'];

    $stmt = $conn->prepare("
        SELECT user_id, full_name
        FROM users
        WHERE stream_id = ?
        AND role = 'faculty'
        AND status = 'Active'
        ORDER BY full_name
    ");

    $stmt->execute([$stream_id]);

    echo '<option value="">-- Select Faculty --</option>';

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo '<option value="' . $row['user_id'] . '">'
            . htmlspecialchars($row['full_name'])
            . '</option>';

    }
}
?>