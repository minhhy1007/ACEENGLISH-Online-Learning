<?php 
require_once __DIR__ . '/../../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function require_auth() {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Token không được cung cấp.']);
        exit;
    }

    $jwt = $matches[1];
    $key = 'YOUR_SECRET_KEY';

    try {
        $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
        $GLOBALS['user_id'] = $decoded->user_id;

    } catch (\Exception $e) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Token không hợp lệ hoặc đã hết hạn.']);
        exit;
    }
}
?>