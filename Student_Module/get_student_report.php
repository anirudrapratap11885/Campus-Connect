<?php
  include '../database_conn.php';
  header("Content-Type: application/json");

  $sql='select st.enrollment_no,
        st.student_name,
        c.course_name,
        streams.stream_name,
        sem.semester_name,
        sec.section_name,
        se.session_name
               from students st 
               inner join sessions se
                    on st.session_id=se.session_id
               inner join courses c
                      on st.course_id=c.course_id
               inner join streams 
                      on st.stream_id=streams.stream_id
               inner join semesters sem
                      on st.semester_id=sem.semester_id
               inner join sections sec
                      on st.section_id=sec.section_id';


if (
    !isset($_POST['course_id']) ||
    !isset($_POST['stream_id']) ||
    !isset($_POST['semester_id']) ||
    !isset($_POST['section_id'])||
    !isset($_POST['session_id'])||
    !isset($_POST['enrollment_id'])||
    !isset($_POST['student_name'])

) {

    

    echo json_encode([
        "success" => false,
        "message" => "Required data is missing."
    ]);

    exit;
}
   $conditions=[];
   $params=[];

  if(!empty($_POST['course_id'])){
    $course_id=$_POST['course_id'];
    $conditions[] = "st.course_id = ?";
    $params[] = $course_id;
  }

  if (!empty($_POST['enrollment_id'])) {

    $enrollment_id = trim($_POST['enrollment_id']);

    $conditions[] = "st.enrollment_no LIKE ?";

    $params[] = "%" . $enrollment_id . "%";
  }

  if (!empty($_POST['student_name'])) {

    $student_name = trim($_POST['student_name']);

    $conditions[] = "st.student_name LIKE ?";

    $params[] = "%" . $student_name . "%";
}


  if (!empty($_POST['stream_id'])) {

    $stream_id = $_POST['stream_id'];

    $conditions[] = "st.stream_id = ?";
    $params[] = $stream_id;
 }

 if (!empty($_POST['semester_id'])) {

    $semester_id = $_POST['semester_id'];

    $conditions[] = "st.semester_id = ?";
    $params[] = $semester_id;
 }




 if (!empty($_POST['section_id'])) {

    $section_id = $_POST['section_id'];

    $conditions[] = "st.section_id = ?";
    $params[] = $section_id;
 }



 if (!empty($_POST['session_id'])) {

    $session_id = $_POST['session_id'];

    $conditions[] = "st.session_id = ?";
    $params[] = $session_id;
 }
  

 if (count($conditions) > 0) {

    $sql .= " WHERE " . implode(" AND ", $conditions);

 }

 $stmt = $conn->prepare($sql);

 $stmt->execute($params);




$students = $stmt->fetchAll(PDO::FETCH_ASSOC);




 echo json_encode([
    "success" => true,
    "students" => $students
 ]);
?>



