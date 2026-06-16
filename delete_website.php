<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'connection.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data["id"]);
$user_id = intval($data["user_id"]);

$sql = "DELETE FROM website WHERE id = $id AND user_id = $user_id";

$result = $obj->query($sql);

if ($result) {
    echo json_encode(["status" => true, "message" => "Website deleted successfully!"]);
} else {
    echo json_encode(["status" => false, "message" => "Delete failed", "error" => $obj->error]);
}
