<?php
// Backend/api/study/rate-card.php

// 1. Cấu hình Headers và Middleware
header('Access-Control-Allow-Origin: http://localhost:5173'); 
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); 
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../config/db.php'; 

require_auth(); // BẮT BUỘC: Xác thực Token
$user_id = $GLOBALS['user_id']; 

try {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!isset($data->word_id) || !isset($data->difficulty)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Thiếu word_id hoặc difficulty.']);
        exit;
    }

    $word_id = $data->word_id;
    $difficulty = $data->difficulty;

    // 2. Logic tính toán SRS (ĐƠN GIẢN HÓA VÍ DỤ)
    $interval_days = 1; 
    
    if ($difficulty === 'Easy') {
        $interval_days = 7; // Ôn sau 7 ngày
    } elseif ($difficulty === 'Medium') {
        $interval_days = 3; // Ôn sau 3 ngày
    } else { // Hard
        $interval_days = 1; // Ôn lại sau 1 ngày
    }
    
    // Tính toán thời điểm ôn tập tiếp theo
    $next_review_timestamp = time() + ($interval_days * 24 * 3600); // Thêm số ngày tính bằng giây
    $next_review_date = date('Y-m-d H:i:s', $next_review_timestamp);
    $last_reviewed = date('Y-m-d H:i:s');
    
    // 3. Cập nhật Database
    $stmt = $pdo->prepare("
        UPDATE user_words 
        SET next_review = :next_review, 
            difficulty_level = :difficulty,
            last_reviewed = :last_reviewed
        WHERE user_id = :user_id AND word_id = :word_id
    ");
    
    $stmt->execute([
        ':next_review' => $next_review_date,
        ':difficulty' => $difficulty,
        ':last_reviewed' => $last_reviewed,
        ':user_id' => $user_id,
        ':word_id' => $word_id,
    ]);

    // 4. Trả về kết quả thành công
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Tiến trình SRS đã được lưu.',
        'next_review' => $next_review_date
    ]);

} catch (\Exception $e) {
    error_log("Rate Card Error: " . $e->getMessage()); 
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi máy chủ khi lưu tiến trình.']);
}
?>