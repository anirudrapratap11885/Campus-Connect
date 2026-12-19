<?php
  include "../../database_conn.php";
  if(isset($_GET['id'])){
    $sub_id=$_GET['id'];
    $stmt=$conn->prepare('delete from subjects where subject_id=?');
    $result=$stmt->execute([$sub_id]);
    if($result){
        echo "<script>alert('subject deleted successfully');</script>";
         header("Location: ../../dashboard.php?page=view_subjects");
            exit();
      }
      else{
        echo "<script>alert('something went wrong');</script>";
      }

  }
?>
   