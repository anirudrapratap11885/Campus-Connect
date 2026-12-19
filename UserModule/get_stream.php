<?php
  include "../database_conn.php";

$stmt_streams=$conn->prepare('select * from streams');
$stmt_streams->execute();
echo '<option value="">-- All Departments --</option>';
while (
        $row =
        $stmt_streams->fetch(PDO::FETCH_ASSOC)
    ) {

        echo '<option value="' .
            $row['stream_id'] .
            '">' .
            htmlspecialchars(
                $row['stream_name']
            ) .
            '</option>';

    }
?>
