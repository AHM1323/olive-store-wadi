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

switch($method) {
    case 'GET':
        if (isset($_GET['search'])) {
            // البحث عن طلب
            $search_term = $_GET['search'];
            $stmt = $db->prepare("
                SELECT o.*, 
                       GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR ', ') as items
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE o.id = ? OR o.customer_phone = ? OR o.customer_email = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC
            ");
            $stmt->execute([$search_term, $search_term, $search_term]);
        } else {
            // الحصول على جميع الطلبات
            $stmt = $db->prepare("
                SELECT o.*, 
                       GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR ', ') as items
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                LEFT JOIN products p ON oi.product_id = p.id 
                GROUP BY o.id
                ORDER BY o.created_at DESC
            ");
            $stmt->execute();
        }
        
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($orders, JSON_UNESCAPED_UNICODE);
        break;
        
    case 'POST':
        // إنشاء طلب جديد
        $data = json_decode(file_get_contents("php://input"), true);
        
        try {
            $db->beginTransaction();
            
            // إنشاء الطلب
            $stmt = $db->prepare("
                INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, payment_method, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['customer_name'],
                $data['customer_email'],
                $data['customer_phone'],
                $data['customer_address'],
                $data['total_amount'],
                $data['payment_method'] ?? 'cash',
                $data['notes'] ?? ''
            ]);
            
            $order_id = $db->lastInsertId();
            
            // إضافة عناصر الطلب
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            
            foreach ($data['items'] as $item) {
                $stmt->execute([
                    $order_id,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            // مسح السلة
            $session_id = session_id();
            $stmt = $db->prepare("DELETE FROM cart WHERE session_id = ?");
            $stmt->execute([$session_id]);
            
            $db->commit();
            
            echo json_encode([
                'message' => 'تم إنشاء الطلب بنجاح',
                'order_id' => $order_id
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            $db->rollback();
            http_response_code(500);
            echo json_encode(['message' => 'خطأ في إنشاء الطلب: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    case 'PUT':
        // تحديث حالة الطلب
        $data = json_decode(file_get_contents("php://input"), true);
        $order_id = $data['order_id'];
        $status = $data['status'];
        
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            echo json_encode(['message' => 'تم تحديث حالة الطلب'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'خطأ في تحديث الطلب'], JSON_UNESCAPED_UNICODE);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['message' => 'طريقة غير مدعومة'], JSON_UNESCAPED_UNICODE);
        break;
}
?>