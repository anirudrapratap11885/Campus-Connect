<?php

include "../../database_conn.php";

if(isset($_GET['id'])){

    $id=$_GET['id'];

    $stmt3=$conn->prepare("
        SELECT status
        FROM sections
        WHERE section_id=?
    ");

    $stmt3->execute([$id]);

    $row=$stmt3->fetch(PDO::FETCH_ASSOC);

    if($row['status']=="Active"){

        $status="Inactive";

    }else{

        $status="Active";

    }

    $update=$conn->prepare("
        UPDATE sections
        SET status=?
        WHERE section_id=?
    ");

    $update->execute([$status,$id]);


}

echo "<script>
window.location.href='../../dashboard.php?page=view_sections';
</script>";
exit();



?>