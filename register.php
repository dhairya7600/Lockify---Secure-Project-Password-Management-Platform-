<?php
// Enable CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight (OPTIONS) requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include your DB connection file
include 'connection.php';

$data = json_decode(file_get_contents("php://input"), true);

// Extract data
$username         = $data["username"] ?? '';
$email            = $data["email"] ?? '';
$contact          = $data["contact"] ?? '';
$password         = $data["password"] ?? '';
$profile_password = $data["profile_password"] ?? '';

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Validate required fields
if (!$username || !$email || !$password || !$contact || !$profile_password) {
    echo json_encode([
        "status" => false,
        "message" => "All required fields must be filled"
    ]);
    exit();
}

// Prepare and bind SQL query safely
$stmt = $obj->prepare("INSERT INTO users (username, email, password, contact, profile_password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $email, $hashedPassword, $contact, $profile_password);

if ($stmt === false) {
    echo json_encode([
        "status" => false,
        "message" => "SQL error: " . $obj->error
    ]);
    exit();
}


// Execute and respond
if ($stmt->execute()) {
    echo json_encode(["status" => true,  "message" => "User Registered Successfully!"]);
} else {
    echo json_encode(["status" => false,"message" => "Registration Failed: " . $stmt->error]);
}

$stmt->close();
$obj->close();
