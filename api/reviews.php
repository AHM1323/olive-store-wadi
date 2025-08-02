<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // الحصول على التقييمات
        $stmt = $db->prepare("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 10");
        $stmt->execute();
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($reviews, JSON_UNESCAPED_UNICODE);
        break;
        
    case 'POST':
        // إضافة تقييم جديد
        $data = json_decode(file_get_contents("php://input"), true);
        
        $stmt = $db->prepare("INSERT INTO reviews (customer_name, rating, comment) VALUES (?, ?, ?)");
        
        if ($stmt->execute([
            $data['customer_name'],
            $data['rating'],
            $data['comment']
        ])) {
            echo json_encode(['message' => 'تم إضافة التقييم بنجاح'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'خطأ في إضافة التقييم'], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['message' => 'طريقة غير مدعومة'], JSON_UNESCAPED_UNICODE);
        break;
}
?>