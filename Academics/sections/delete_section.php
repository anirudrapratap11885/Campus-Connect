<?php
  include "../../database_conn.php";
  if(isset($_GET['id'])){
    $sec_id=$_GET['id'];
    $stmt=$conn->prepare('delete from sections where section_id=?');
    $result=$stmt->execute([$sec_id]);
    if($result){
        echo "<script>alert('section deleted successfully');</script>";
         header("Location: ../../dashboard.php?page=view_sections");
            exit();
      }
      else{
        echo "<script>alert('something went wrong');</script>";
      }

  }
?>