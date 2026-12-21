
<?php

header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../vendor/autoload.php";

use Firebase\JWT\JWT;

// Load JWT secret key
$secretKey = require_once "../config/jwt_secret.php";

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "status" => false,
        "message" => "Only POST method allowed"
    ]);

    exit;
}

// Receive JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Validate fields
if (
    empty($data['email']) ||
    empty($data['password'])
) {

    http_response_code(400);

    echo json_encode([
        "status" => false,
        "message" => "Email and Password are required"
    ]);

    exit;
}

// Store values
$email = trim($data["email"]);
$password = $data["password"];

// Find user by email
$sql = "SELECT * FROM users WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":email" => $email
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify password
if (!$user || !password_verify($password, $user["password"])) {

    http_response_code(401);

    echo json_encode([
        "status" => false,
        "message" => "Invalid email or password"
    ]);

    exit;
}

// Generate JWT token
$issuedAt = time();
$expireAt = $issuedAt + 3600;

$payload = [
    "iss" => "http://localhost/job-portal-api",
    "iat" => $issuedAt,
    "exp" => $expireAt,
    "sub" => (string) $user["id"],
    "role" => $user["role"]
];

$token = JWT::encode($payload, $secretKey, 'HS256');

// Send successful response
http_response_code(200);

echo json_encode([
    "status" => true,
    "message" => "Login successful",
    "token" => $token,
    "expires_in" => 3600,
    "user" => [
        "id" => $user["id"],
        "name" => $user["name"],
        "email" => $user["email"],
        "role" => $user["role"]
    ]
]);

?>
