<?php
  include "database_conn.php";
  header("Content-Type: application/json");
  session_start();
  $user_id=$_SESSION['user_id'];

  if($_SESSION['role']=='admin' || $_SESSION['role']=='super_admin'){
          $sql='select c.course_name,sum(IF(at.status=?,1,0))as present,sum(IF(at.status=?,1,0)) as absent from courses c left join attendance as at on c.course_id=at.course_id where at.attendance_date=curdate() group by c.course_name';
          $card_data=$conn->prepare($sql);
          $card_data->execute(['Present','Absent']);
          $result=$card_data->fetchAll(PDO::FETCH_ASSOC);
  if($card_data->rowCount()==0){
      echo json_encode([
        "success"=>false,
        "message"=>"No records found!"
      ]);
      exit();
  }
  echo json_encode([
    "success"=>true,
    "attendance_overview"=>$result
  ]); 

  }

  else {

    $sql = '
        SELECT
            c.course_name,
            SUM(IF(at.status = ?, 1, 0)) AS present,
            SUM(IF(at.status = ?, 1, 0)) AS absent

        FROM courses c

        LEFT JOIN attendance at
            ON c.course_id = at.course_id

        INNER JOIN subject_allocation sa
            ON at.allocation_id = sa.allocation_id

        WHERE sa.user_id = ? and at.attendance_date=CURDATE()

        GROUP BY c.course_name
    ';

    $card_data = $conn->prepare($sql);

    $card_data->execute([
        'Present',
        'Absent',
        $user_id
    ]);

    $result =
        $card_data->fetchAll(PDO::FETCH_ASSOC);


    if ($card_data->rowCount() == 0) {

        echo json_encode([
            "success" => false,
            "message" => "No records found!"
        ]);

        exit();
    }


    echo json_encode([
        "success" => true,
        "attendance_overview" => $result
    ]);
}
  
?>

   