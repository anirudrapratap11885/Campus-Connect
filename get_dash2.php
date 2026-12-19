<?php

include "database_conn.php";

header('Content-Type: application/json');

session_start();

$user_id = $_SESSION['user_id'];


if (
    $_SESSION['role'] == 'admin' ||
    $_SESSION['role'] == 'super_admin'
) {

    $course_stmt = $conn->prepare(
        'SELECT COUNT(*) AS courses
         FROM courses c'
    );

    $streams_stmt = $conn->prepare(
        'SELECT COUNT(*) AS streams
         FROM streams'
    );

    $sub_stmt = $conn->prepare(
        'SELECT COUNT(*) AS subjects
         FROM subjects'
    );

    $sec_stmt = $conn->prepare(
        'SELECT COUNT(*) AS sections
         FROM sections'
    );


    $course_stmt->execute();

    $streams_stmt->execute();

    $sub_stmt->execute();

    $sec_stmt->execute();


    $course =
        $course_stmt->fetch(PDO::FETCH_ASSOC);

    $streams =
        $streams_stmt->fetch(PDO::FETCH_ASSOC);

    $sub =
        $sub_stmt->fetch(PDO::FETCH_ASSOC);

    $sec =
        $sec_stmt->fetch(PDO::FETCH_ASSOC);


}


else {

    $course_stmt = $conn->prepare(
        'SELECT COUNT(DISTINCT course_id) AS courses

         FROM subject_allocation

         WHERE user_id = ?'
    );


    $streams_stmt = $conn->prepare(
        'SELECT COUNT(DISTINCT stream_id) AS streams

         FROM subject_allocation

         WHERE user_id = ?'
    );


    $sub_stmt = $conn->prepare(
        'SELECT COUNT(DISTINCT subject_id) AS subjects

         FROM subject_allocation

         WHERE user_id = ?'
    );


    $sec_stmt = $conn->prepare(
        'SELECT COUNT(DISTINCT section_id) AS sections

         FROM subject_allocation

         WHERE user_id = ?'
    );


    $course_stmt->execute([
        $user_id
    ]);

    $streams_stmt->execute([
        $user_id
    ]);

    $sub_stmt->execute([
        $user_id
    ]);

    $sec_stmt->execute([
        $user_id
    ]);


    $course =
        $course_stmt->fetch(PDO::FETCH_ASSOC);

    $streams =
        $streams_stmt->fetch(PDO::FETCH_ASSOC);

    $sub =
        $sub_stmt->fetch(PDO::FETCH_ASSOC);

    $sec =
        $sec_stmt->fetch(PDO::FETCH_ASSOC);

}


echo json_encode([

    "success" => true,

    "course" =>
        $course['courses'],

    "streams" =>
        $streams['streams'],

    "subject" =>
        $sub['subjects'],

    "section" =>
        $sec['sections']

]);

?>