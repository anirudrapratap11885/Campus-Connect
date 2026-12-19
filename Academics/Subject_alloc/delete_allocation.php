<?php

include "../../database_conn.php";



if(isset($_GET['id'])){

    $allocation_id = $_GET['id'];

    try{

        $stmt = $conn->prepare("
            DELETE
            FROM subject_allocation
            WHERE allocation_id = ?
        ");

        if($stmt->execute([$allocation_id])){

            header("Location: ../../dashboard.php?page=subject_allocation");
            exit();

        }

    }

    catch(PDOException $e){

        die("Error : ".$e->getMessage());

    }

}

?>