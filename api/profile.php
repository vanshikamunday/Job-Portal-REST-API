
<?php

header("Content-Type: application/json");

require_once "../config/database.php";

// Check authentication
require_once "../middleware/auth.php";

// Get logged-in user ID
$userId = $authUser["id"];

// Fetch user details
$sql = "SELECT id, name, email, role, created_at
        FROM users
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $userId
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check user exists
if (!$user) {

    http_response_code(404);

    echo json_encode([
        "status" => false,
        "message" => "User not found"
    ]);

    exit;
}

// Send profile response
http_response_code(200);

echo json_encode([
    "status" => true,
    "message" => "Profile fetched successfully",
    "user" => $user
]);

?>
