<?php
// aceenglish_backend/api/auth/login.php

// 1. TẮT HIỂN THỊ LỖI PHP ĐỂ KHÔNG PHÁ VỠ JSON
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);


header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); 
header('Content-Type: application/json');

// Xử lý Preflight Request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/db.php'; 
require_once __DIR__ . '/../../../vendor/autoload.php'; 

use Firebase\JWT\JWT;

$input = file_get_contents("php://input");
$data = json_decode($input);

// KIỂM TRA INPUT
if (json_last_error() !== JSON_ERROR_NONE || !isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dữ liệu đầu vào không hợp lệ.']);
    exit;
}

$email = $data->email;
$password = $data->password;

try {
    // 1. Tìm người dùng theo Email
    $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Email hoặc mật khẩu không đúng.']);
        exit;
    }

    // 2. Tạo JWT Token
    $key = 'YOUR_SECRET_KEY'; 
    $payload = [
        'iss' => "aceenglish-app", 
        'aud' => "aceenglish-client", 
        'iat' => time(), 
        'exp' => time() + (3600 * 24), 
        'user_id' => $user['id'],
    ];

    $jwt = JWT::encode($payload, $key, 'HS256');

    // 3. Trả về kết quả thành công
    echo json_encode(['success' => true, 'message' => 'Đăng nhập thành công!', 'token' => $jwt]);

} catch (\Exception $e) {
    // Log lỗi PDO/JWT
    error_log("Login Exception: " . $e->getMessage()); 
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi máy chủ nội bộ. Vui lòng kiểm tra log server.']);
}
// KHÔNG CÓ THẺ ĐÓNG ?>