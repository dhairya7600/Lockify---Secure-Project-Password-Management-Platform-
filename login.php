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

$email = $data["email"];
$password = $data["password"];

if (!$email || !$password) {
    echo json_encode([
        "status" => false,
        "message" => "Email and password are required"
    ]);
    exit();
}

$stmt = $obj->prepare("SELECT * FROM users WHERE email = ? ");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    //  Verify entered password with hashed password in DB
    if (password_verify($password, $user['password'])) {
        echo json_encode([
            "status" => true,
            "message" => "Login successful",
            "user" => [
                "user_id" => $user["user_id"],
                "email" => $user["email"]
            ]
        ]);
    } else {
        echo json_encode([
            "status" => false,
            "message" => "Incorrect password"
        ]);
    }
} else {
    echo json_encode([
        "status" => false,
        "message" => "User not found"
    ]);
}

$stmt->close();
$obj->close();
?>
