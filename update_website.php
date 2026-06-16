<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'connection.php';

$data = json_decode(file_get_contents("php://input"),true);

$id = intval($data["id"]);

$website_name= $data["website_name"];
$website_password= $data["website_password"];

$sql = "UPDATE website SET website_name = '$website_name', website_password = '$website_password' WHERE id = $id";
$exe = $obj->query($sql);

if ($exe && $obj->affected_rows > 0) {
    echo json_encode(["status" => true, "message" => "Website Updated Successfully!"]);
} else {
    echo json_encode(["status" => false, "message" => "Update Failed or Unauthorized"]);
}