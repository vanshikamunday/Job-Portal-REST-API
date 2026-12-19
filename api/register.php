<?php

header("Content-Type: application/json");

require_once "../config/database.php";

if($_SERVER['REQUEST_METHOD']!== "POST"){
http_response_code(405);
echo json_encode([
    "status" => false,
    "message" => "Only POST method allowed"
]);
exit;
}
// receives json data
$data = json_decode(file_get_contents("php://input"), true);

// validate fields
if(
empty($data["name"]) ||
empty($data["email"]) ||
empty($data["password"])
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "All fields are required"
    ]);
    exit;
}
// get data

$name = trim($data['name']);
$email = trim($data['email']);
$password = $data['password'];

// validate email
// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        "status" => false,
        "message" => "Invalid email address"
    ]);

    exit;
}

$hashpassword = password_hash($password, PASSWORD_DEFAULT);

try {

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES (:name, :email, :password, :role)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password" => $hashpassword,
        ":role" => "candidate"
    ]);

    http_response_code(201);

    echo json_encode([
        "status" => true,
        "message" => "Registration successful"
    ]);

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {
        http_response_code(409);

        echo json_encode([
            "status" => false,
            "message" => "Email already registered"
        ]);

    } else {
        http_response_code(500);

        echo json_encode([
            "status" => false,
            "message" => "Registration failed"
        ]);
    }
}
?>