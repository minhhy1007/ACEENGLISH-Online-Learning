<?// Backend/api/user/premium-status.php (Tệp mới)

// Cấu hình CORS & Headers
header('Access-Control-Allow-Origin: http://localhost:5173'); 
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); 
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ÁP DỤNG MIDDLEWARE BẢO MẬT
require_once __DIR__ . '/../../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../config/db.php';

require_auth(); // <-- Chạy Middleware

$user_id = $GLOBALS['user_id']; // Lấy user_id từ Middleware

try {
    // 1. Truy vấn thông tin người dùng
    $stmt = $pdo->prepare("SELECT email, username, subscription_end_date FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Người dùng không tồn tại.']);
        exit;
    }
    
    // 2. Logic kiểm tra Premium
    $is_premium = false;
    if ($user['subscription_end_date'] && strtotime($user['subscription_end_date']) > time()) {
        $is_premium = true;
    }
    
    // 3. Trả về thông tin
    echo json_encode([
        'success' => true,
        'data' => [
            'user_id' => $user_id,
            'username' => explode('@', $user['email'])[0], // Dùng phần trước @ làm username tạm
            'is_premium' => $is_premium,
        ]
    ]);

} catch (\Exception $e) {
    error_log("Premium Status Error: " . $e->getMessage()); 
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi máy chủ nội bộ.']);
}
?>