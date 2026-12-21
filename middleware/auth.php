
<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secretKey = require __DIR__ . "/../config/jwt_secret.php";

// Get Authorization header
$headers = getallheaders();

$authHeader = $headers["Authorization"] ?? "";

if (empty($authHeader)) {

    http_response_code(401);

    echo json_encode([
        "status" => false,
        "message" => "Authorization token required"
    ]);

    exit;
}

// Check Bearer token format
if (!preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {

    http_response_code(401);

    echo json_encode([
        "status" => false,
        "message" => "Invalid token format"
    ]);

    exit;
}

$token = $matches[1];

// Verify JWT token
try {

    $decoded = JWT::decode(
        $token,
        new Key($secretKey, 'HS256')
    );

    // Store authenticated user information
    $authUser = [
        "id" => $decoded->sub,
        "role" => $decoded->role
    ];

} catch (Exception $e) {

    http_response_code(401);

    echo json_encode([
        "status" => false,
        "message" => "Invalid or expired token"
    ]);

    exit;
}

?>
