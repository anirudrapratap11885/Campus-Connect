<?php
   include "../../database_conn.php";
   if(isset($_GET['id'])){
      $st_id=$_GET['id'];
      $stmt=$conn->prepare("delete from streams where stream_id=?");
      $result=$stmt->execute([$st_id]);
      if($result){
        echo "<script>alert('stream deleted successfully');</script>";
         header("Location: ../../dashboard.php?page=view_streams");
            exit();
      }
      else{
        echo "<script>alert('something went wrong');</script>";
      }
   }
?>