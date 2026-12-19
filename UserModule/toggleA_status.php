<?php

include "../database_conn.php";

$id = $_GET['id'];

$stmt = $conn->prepare("
SELECT status
FROM users
WHERE user_id = ?
");

$stmt->execute([$id]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

$newStatus = ($row['status']=="Active") ? "Inactive" : "Active";

$update = $conn->prepare("
UPDATE users
SET status=?
WHERE user_id=?
");

$update->execute([$newStatus,$id]);

header("Location: ../dashboard.php?page=view_user");
exit();

?>