<?php

include "../database_conn.php";
if(isset($_GET['id'])){
      $id = $_GET['id'];

$stmt = $conn->prepare("
DELETE FROM users
WHERE user_id=?
");

$stmt->execute([$id]);

header("Location: ../dashboard.php?page=view_user");
exit();
}
?>