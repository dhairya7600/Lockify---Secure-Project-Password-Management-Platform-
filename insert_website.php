<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'connection.php';

// Decode JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
$website_name = $data["website_name"] ;
$website_password = $data["website_password"] ;
$user_id = intval($data["user_id"]);

// Check if required data is present
if (
    empty($data["website_name"]) ||
    empty($data["website_password"]) ||
    !isset($data["user_id"])
) {
    echo json_encode(["status" => false, "message" => "Missing required fields"]);
    exit();
}

// Use prepared statement to avoid SQL injection
$stmt = $obj->prepare("INSERT INTO website (website_name, website_password, user_id) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $website_name, $website_password, $user_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Website Inserted Successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Insert Failed",
        "error" => $stmt->error
    ]);
}
?>
