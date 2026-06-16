<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'connection.php';

$data = json_decode(file_get_contents("php://input"),true);
if (!isset($data["user_id"])) {
    echo json_encode(["status" => false, "message" => "User ID is missing"]);
    exit();
}
$user_id = intval($data["user_id"]);

$user = "SELECT * From users WHERE user_id = '$user_id'";
$result= $obj->query($user);

if ($result->num_rows === 1) {
    $sql = "SELECT * From website where user_id ='$user_id'";
    $exe = $obj->query($sql);

    $websites = [];
    while ($row = $exe->fetch_assoc()) {
    $websites[] = $row;
    }
    echo json_encode(["status" => true, "website" => $websites]);
} else {
    echo json_encode(["status" => false, "message" => "User not found"]);

}