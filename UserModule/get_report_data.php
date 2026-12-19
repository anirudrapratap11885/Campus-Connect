<?php

include "../database_conn.php";

header("Content-Type: application/json");


if (
    !isset($_POST['stream_id']) ||
    !isset($_POST['role_name']) ||
    !isset($_POST['user_email']) ||
    !isset($_POST['user_name'])
) {

    echo json_encode([
        "success" => false,
        "message" => "Data is incomplete"
    ]);

    exit();
}


$sql = 'SELECT * FROM users AS u inner join streams s on u.stream_id=s.stream_id';

$conditions = [];
$params = [];


if (!empty($_POST['stream_id'])) {

    $stream_id = $_POST['stream_id'];

    $conditions[] = "u.stream_id = ?";

    $params[] = $stream_id;
}


if (!empty($_POST['role_name'])) {

    $role = $_POST['role_name'];

    $conditions[] = "u.role = ?";

    $params[] = $role;
}


if (!empty($_POST['user_email'])) {

    $email_id = $_POST['user_email'];

    $conditions[] = "u.email LIKE ?";

    $params[] = '%' . $email_id . '%';
}


if (!empty($_POST['user_name'])) {

    $user_name = $_POST['user_name'];

    $conditions[] = "u.full_name LIKE ?";

    $params[] = '%' . $user_name . '%';
}


if (count($conditions) > 0) {

    $sql .= ' WHERE ' . implode(' AND ', $conditions);

}


$stmt_user = $conn->prepare($sql);

$stmt_user->execute($params);

$result = $stmt_user->fetchAll(PDO::FETCH_ASSOC);


echo json_encode([

    "success" => true,

    "user_data" => $result

]);

?>