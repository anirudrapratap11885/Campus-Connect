<?php

include "../../database_conn.php";

if(isset($_GET['id'])){

    $id=$_GET['id'];

  

    $stmt3=$conn->prepare("
        SELECT status
        FROM subjects
        WHERE subject_id=?
    ");

    $stmt3->execute([$id]);

    $row=$stmt3->fetch(PDO::FETCH_ASSOC);



    if($row['status']=="Active"){

        $status="Inactive";

    }else{

        $status="Active";

    }

    $update=$conn->prepare("
        UPDATE subjects
        SET status=?
        WHERE subject_id=?
    ");

    $result=$update->execute([$status,$id]);


}

echo "<script>
window.location.href='../../dashboard.php?page=view_subjects';
</script>";
exit();



?>