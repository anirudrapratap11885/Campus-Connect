<?php

include "../database_conn.php";

session_start();

header("Content-Type: application/json");


/* =====================================================
   SESSION CHECK
===================================================== */

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role'])
) {

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit;
}


$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];


/* =====================================================
   POST DATA CHECK
===================================================== */

if (
    !isset($_POST['course_id']) ||
    !isset($_POST['stream_id']) ||
    !isset($_POST['sem_id']) ||
    !isset($_POST['sub_id']) ||
    !isset($_POST['allocation_id']) ||
    !isset($_POST['attendance_date']) ||
    !isset($_POST['sec_id'])
) {

    echo json_encode([
        "success" => false,
        "message" => "Required data is missing."
    ]);

    exit;
}


/* =====================================================
   GET POST DATA
===================================================== */

$course_id   = $_POST['course_id'];
$stream_id   = $_POST['stream_id'];
$sem_id      = $_POST['sem_id'];
$sub_id      = $_POST['sub_id'];
$sec_id      = $_POST['sec_id'];
$allocate_id = $_POST['allocation_id'];
$date        = $_POST['attendance_date'];


/* =====================================================
   ROLE CHECK
===================================================== */

if (
    $role != 'faculty' &&
    $role != 'admin' &&
    $role != 'super_admin'
) {

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit;
}


/* =====================================================
   FACULTY AUTHORIZATION
===================================================== */

if ($role == 'faculty') {

    /*
     * Check that:
     *
     * 1. allocation_id belongs to logged-in faculty
     * 2. course belongs to that allocation
     * 3. stream belongs to that allocation
     * 4. semester belongs to that allocation
     * 5. section belongs to that allocation
     * 6. subject belongs to that allocation
     */

    $check_allocation = $conn->prepare("

        SELECT
            allocation_id

        FROM subject_allocation

        WHERE allocation_id = ?

        AND user_id = ?

        AND course_id = ?

        AND stream_id = ?

        AND semester_id = ?

        AND section_id = ?

        AND subject_id = ?

    ");


    $check_allocation->execute([

        $allocate_id,

        $user_id,

        $course_id,

        $stream_id,

        $sem_id,

        $sec_id,

        $sub_id

    ]);


    $allocation =
        $check_allocation->fetch(PDO::FETCH_ASSOC);


    /*
     * Allocation does not belong to
     * this faculty or details do not match.
     */

    if (!$allocation) {

        echo json_encode([

            "success" => false,

            "message" =>
                "You are not authorized to view this attendance."

        ]);

        exit;
    }
}


/* =====================================================
   ADMIN / SUPER ADMIN
===================================================== */

else if (
    $role == 'admin' ||
    $role == 'super_admin'
) {

    /*
     * Admin and Super Admin have
     * full access.
     */

}


/* =====================================================
   TOTAL STUDENTS
===================================================== */

$stmt_total = $conn->prepare("

    SELECT
        COUNT(*) AS total_st

    FROM attendance

    WHERE course_id = ?

    AND stream_id = ?

    AND semester_id = ?

    AND section_id = ?

    AND subject_id = ?

    AND allocation_id = ?

    AND attendance_date = ?

");


$stmt_total->execute([

    $course_id,

    $stream_id,

    $sem_id,

    $sec_id,

    $sub_id,

    $allocate_id,

    $date

]);


$total_student =
    $stmt_total->fetch(PDO::FETCH_ASSOC);


/* =====================================================
   PRESENT STUDENTS
===================================================== */

$stmt_present = $conn->prepare("

    SELECT
        COUNT(*) AS total_st

    FROM attendance

    WHERE course_id = ?

    AND stream_id = ?

    AND semester_id = ?

    AND section_id = ?

    AND subject_id = ?

    AND allocation_id = ?

    AND attendance_date = ?

    AND status = ?

");


$stmt_present->execute([

    $course_id,

    $stream_id,

    $sem_id,

    $sec_id,

    $sub_id,

    $allocate_id,

    $date,

    'Present'

]);


$present_student =
    $stmt_present->fetch(PDO::FETCH_ASSOC);


/* =====================================================
   ABSENT STUDENTS
===================================================== */

$stmt_absent = $conn->prepare("

    SELECT
        COUNT(*) AS total_st

    FROM attendance

    WHERE course_id = ?

    AND stream_id = ?

    AND semester_id = ?

    AND section_id = ?

    AND subject_id = ?

    AND allocation_id = ?

    AND attendance_date = ?

    AND status = ?

");


$stmt_absent->execute([

    $course_id,

    $stream_id,

    $sem_id,

    $sec_id,

    $sub_id,

    $allocate_id,

    $date,

    'Absent'

]);


$absent_student =
    $stmt_absent->fetch(PDO::FETCH_ASSOC);


/* =====================================================
   ATTENDANCE PERCENTAGE
===================================================== */

if ($total_student['total_st'] > 0) {

    $pct =
        (
            $present_student['total_st']
            /
            $total_student['total_st']
        ) * 100;

} else {

    $pct = 0;

}


/* =====================================================
   STUDENT ATTENDANCE RECORDS
===================================================== */

$stmt_attendance = $conn->prepare("

    SELECT

        at.attendance_id,

        s.enrollment_no,

        s.student_name,

        at.status

    FROM attendance at

    INNER JOIN subject_allocation sub_alloc

        ON at.allocation_id =
           sub_alloc.allocation_id

    INNER JOIN students s

        ON at.student_id =
           s.student_id

    INNER JOIN courses c

        ON at.course_id =
           c.course_id

    INNER JOIN streams st

        ON at.stream_id =
           st.stream_id

    INNER JOIN semesters sem

        ON at.semester_id =
           sem.semester_id

    INNER JOIN sections sec

        ON at.section_id =
           sec.section_id

    INNER JOIN subjects sub

        ON at.subject_id =
           sub.subject_id

    WHERE at.course_id = ?

    AND at.stream_id = ?

    AND at.semester_id = ?

    AND at.section_id = ?

    AND at.subject_id = ?

    AND at.allocation_id = ?

    AND at.attendance_date = ?

    ORDER BY s.student_name

");


$stmt_attendance->execute([

    $course_id,

    $stream_id,

    $sem_id,

    $sec_id,

    $sub_id,

    $allocate_id,

    $date

]);


$attendance_records =
    $stmt_attendance->fetchAll(
        PDO::FETCH_ASSOC
    );


/* =====================================================
   JSON RESPONSE
===================================================== */

$data = [

    "success" => true,

    "message" =>
        "Attendance API is working",

    "total" =>
        $total_student['total_st'],

    "present" =>
        $present_student['total_st'],

    "absent" =>
        $absent_student['total_st'],

    "pct" =>
        round($pct, 2),

    "attendance_record" =>
        $attendance_records

];


echo json_encode($data);

?>