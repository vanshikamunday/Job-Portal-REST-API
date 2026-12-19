<?php
header("Content-Type: application/json");
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Only POST method allowed"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if(
    empty($data['email']) || empty($data['password'])){
        http_response_code(400);
        echo json_encode([
            "status" => false,
            "message" => "Email and Password are required"
        ]);
    exit;
    }

    $email = trim($data["email"]);
$password = $data["password"];

$sql = "SELECT * FROM users WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":email" => $email
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($password, $user["password"])) {

    http_response_code(401);

    echo json_encode([
        "status" => false,
        "message" => "Invalid email or password"
    ]);
    exit;
}
http_response_code(200);

echo json_encode([
    "status" => true,
    "message" => "Login successful",
    "user" => [
        "id" => $user["id"],
        "name" => $user["name"],
        "email" => $user["email"],
        "role" => $user["role"]
    ]
]);
?>














