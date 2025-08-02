<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // الحصول على منتج واحد
            $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                echo json_encode($product, JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'المنتج غير موجود'], JSON_UNESCAPED_UNICODE);
            }
        } else {
            // الحصول على جميع المنتجات
            $category = isset($_GET['category']) ? $_GET['category'] : '';
            
            if ($category && $category !== 'all') {
                $stmt = $db->prepare("SELECT * FROM products WHERE category LIKE ? ORDER BY created_at DESC");
                $stmt->execute(['%' . $category . '%']);
            } else {
                $stmt = $db->prepare("SELECT * FROM products ORDER BY created_at DESC");
                $stmt->execute();
            }
            
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($products, JSON_UNESCAPED_UNICODE);
        }
        break;
        
    case 'POST':
        // إضافة منتج جديد
        $data = json_decode(file_get_contents("php://input"), true);
        
        $stmt = $db->prepare("INSERT INTO products (name, description, price, category, origin, grade, weight, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['origin'],
            $data['grade'],
            $data['weight'],
            $data['image'] ?? 'default.jpg'
        ])) {
            echo json_encode(['message' => 'تم إضافة المنتج بنجاح'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'خطأ في إضافة المنتج'], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['message' => 'طريقة غير مدعومة'], JSON_UNESCAPED_UNICODE);
        break;
}
?>