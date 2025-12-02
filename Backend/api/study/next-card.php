<?php
// Backend/api/study/next-card.php

// 1. Cấu hình Headers và Middleware
header('Access-Control-Allow-Origin: http://localhost:5173'); 
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); 
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../config/db.php'; 

require_auth(); // BẮT BUỘC: Xác thực Token
$user_id = $GLOBALS['user_id']; 

try {
    // Giới hạn số thẻ lấy trong 1 phiên
    $limit = 10; 
    $now = date('Y-m-d H:i:s');
    
    // 2. Truy vấn Database
    // Lấy các từ vựng đã đến thời điểm ôn tập (next_review <= NOW())
    $stmt = $pdo->prepare("
        SELECT 
            w.id AS word_id, 
            w.word, 
            w.meaning, 
            w.example,
            uw.next_review
        FROM user_words uw
        JOIN words w ON uw.word_id = w.id
        WHERE uw.user_id = :user_id 
        AND uw.next_review <= :now
        ORDER BY uw.next_review ASC 
        LIMIT :limit
    ");
    
    // Binding tham số
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':now', $now, PDO::PARAM_STR);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();
    $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Trả về kết quả
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Tải thẻ ôn tập thành công.',
        'cards' => $cards
    ]);

} catch (\Exception $e) {
    error_log("Load Next Card Error: " . $e->getMessage()); 
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi máy chủ khi tải thẻ ôn tập.']);
}
?>