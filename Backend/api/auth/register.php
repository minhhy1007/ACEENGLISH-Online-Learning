<?php
// aceenglish_backend/api/auth/register.php

// 1. TẮT HIỂN THỊ LỖI PHP ĐỂ KHÔNG PHÁ VỠ JSON
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// --- CÁC HEADER CẦN THIẾT ĐỂ GIẢI QUYẾT LỖI CORS ---
// Sửa trong file register.php và login.php
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); 
header('Content-Type: application/json');

// Xử lý Preflight Request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}
// --------------------------------------------------------

// KẾT NỐI DB VÀ LOAD COMPOSER
require_once '../config/db.php'; 

// Dòng này cần nếu bạn dùng thư viện khác trong tương lai, nên giữ
// require_once __DIR__ . '/../../../vendor/autoload.php'; 

$data = json_decode(file_get_contents("php://input"));

// KIỂM TRA INPUT
if (!isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp email và mật khẩu.']);
    exit;
}

$email = $data->email;
$password = $data->password;

$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // 1. Chèn người dùng mới
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
    $stmt->execute([$email, $password_hash]);

    echo json_encode(['success' => true, 'message' => 'Đăng ký thành công! Vui lòng đăng nhập.']);

} catch (PDOException $e) {
    // Log lỗi PDO
    error_log("PDO Register Error: " . $e->getMessage()); 
    
    if ($e->getCode() === '23000') { // Mã lỗi cho UNIQUE constraint violation
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Email đã tồn tại.']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Lỗi máy chủ nội bộ.']);
    }
}