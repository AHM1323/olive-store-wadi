<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

// الحصول على معرف الجلسة
$session_id = session_id();

switch($method) {
    case 'GET':
        // الحصول على عناصر السلة
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.image 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.session_id = ?
        ");
        $stmt->execute([$session_id]);
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($cart_items, JSON_UNESCAPED_UNICODE);
        break;
        
    case 'POST':
        // إضافة منتج للسلة
        $data = json_decode(file_get_contents("php://input"), true);
        $product_id = $data['product_id'];
        $quantity = $data['quantity'] ?? 1;
        
        // التحقق من وجود المنتج في السلة
        $stmt = $db->prepare("SELECT * FROM cart WHERE product_id = ? AND session_id = ?");
        $stmt->execute([$product_id, $session_id]);
        $existing_item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing_item) {
            // تحديث الكمية
            $new_quantity = $existing_item['quantity'] + $quantity;
            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_quantity, $existing_item['id']]);
        } else {
            // إضافة عنصر جديد
            $stmt = $db->prepare("INSERT INTO cart (product_id, quantity, session_id) VALUES (?, ?, ?)");
            $stmt->execute([$product_id, $quantity, $session_id]);
        }
        
        echo json_encode(['message' => 'تم إضافة المنتج للسلة'], JSON_UNESCAPED_UNICODE);
        break;
        
    case 'PUT':
        // تحديث كمية المنتج في السلة
        $data = json_decode(file_get_contents("php://input"), true);
        $cart_id = $data['cart_id'];
        $quantity = $data['quantity'];
        
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?");
        if ($stmt->execute([$quantity, $cart_id, $session_id])) {
            echo json_encode(['message' => 'تم تحديث الكمية'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'خطأ في تحديث الكمية'], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    case 'DELETE':
        // حذف منتج من السلة
        if (isset($_GET['id'])) {
            $cart_id = $_GET['id'];
            $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
            if ($stmt->execute([$cart_id, $session_id])) {
                echo json_encode(['message' => 'تم حذف المنتج من السلة'], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'خطأ في حذف المنتج'], JSON_UNESCAPED_UNICODE);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'معرف المنتج مطلوب'], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['message' => 'طريقة غير مدعومة'], JSON_UNESCAPED_UNICODE);
        break;
}
?>