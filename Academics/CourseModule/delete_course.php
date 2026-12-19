<?php
include "../../database_conn.php";

if(isset($_GET['id'])){

    $co_id = $_GET['id'];

    try{

        $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");

        if($stmt->execute([$co_id])){

            header("Location: ../../dashboard.php?page=view_course&msg=deleted");
            exit();

        }

    }

    catch(PDOException $e){

        die("Error : ".$e->getMessage());

    }

}