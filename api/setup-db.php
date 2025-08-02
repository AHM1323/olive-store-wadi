<?php
/**
 * إعداد قاعدة البيانات لـ Vercel
 * يجب استدعاء هذا الملف بعد النشر على Vercel
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// التحقق من وجود متغيرات البيئة
function checkEnvironmentVariables() {
    $required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
    $missing = [];
    
    foreach ($required as $var) {
        if (!getenv($var)) {
            $missing[] = $var;
        }
    }
    
    return $missing;
}

// إنشاء الاتصال بقاعدة البيانات
function createConnection() {
    $host = getenv('DB_HOST');
    $dbname = getenv('DB_NAME');
    $username = getenv('DB_USER');
    $password = getenv('DB_PASS');
    $port = getenv('DB_PORT') ?: '3306';
    
    try {
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]);
        
        return $pdo;
    } catch (PDOException $e) {
        throw new Exception("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
    }
}

// إنشاء الجداول
function createTables($pdo) {
    $tables = [
        'products' => "
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL,
                image VARCHAR(255),
                category VARCHAR(100),
                stock INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'users' => "
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL,
                phone VARCHAR(20),
                address TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'orders' => "
            CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                total_amount DECIMAL(10,2) NOT NULL,
                status VARCHAR(50) DEFAULT 'pending',
                customer_name VARCHAR(255) NOT NULL,
                customer_phone VARCHAR(20) NOT NULL,
                customer_address TEXT NOT NULL,
                notes TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'order_items' => "
            CREATE TABLE IF NOT EXISTS order_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                product_id INT NOT NULL,
                quantity INT NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'cart' => "
            CREATE TABLE IF NOT EXISTS cart (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_id VARCHAR(255) NOT NULL,
                product_id INT NOT NULL,
                quantity INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'reviews' => "
            CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT NOT NULL,
                user_name VARCHAR(255) NOT NULL,
                rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
                comment TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        "
    ];
    
    $created = [];
    foreach ($tables as $name => $sql) {
        try {
            $pdo->exec($sql);
            $created[] = $name;
        } catch (PDOException $e) {
            throw new Exception("فشل إنشاء جدول {$name}: " . $e->getMessage());
        }
    }
    
    return $created;
}

// إدراج البيانات التجريبية
function insertSampleData($pdo) {
    // التحقق من وجود بيانات
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() > 0) {
        return "البيانات موجودة مسبقاً";
    }
    
    // إدراج المنتجات
    $products = [
        ['بصل مصري', 'بصل طازج من المزارع المصرية', 15.00, 'onions.jpg', 'خضروات', 100],
        ['زيتون أخضر', 'زيتون أخضر طبيعي', 25.00, 'green-olives.jpg', 'مخللات', 50],
        ['زيتون أسود', 'زيتون أسود مملح', 30.00, 'black-olives.jpg', 'مخللات', 50],
        ['خيار مخلل', 'خيار مخلل طازج', 20.00, 'pickled-cucumber.jpg', 'مخللات', 75],
        ['فلفل حار مخلل', 'فلفل حار مخلل حسب الطلب', 18.00, 'hot-pepper.jpg', 'مخللات', 60],
        ['مكسرات مشكلة', 'خليط من أفضل المكسرات', 45.00, 'mixed-nuts.jpg', 'مكسرات', 30]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO products (name, description, price, image, category, stock) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($products as $product) {
        $stmt->execute($product);
    }
    
    return "تم إدراج " . count($products) . " منتج";
}

// المعالجة الرئيسية
try {
    // التحقق من متغيرات البيئة
    $missing = checkEnvironmentVariables();
    if (!empty($missing)) {
        throw new Exception("متغيرات البيئة المفقودة: " . implode(', ', $missing));
    }
    
    // إنشاء الاتصال
    $pdo = createConnection();
    
    // إنشاء الجداول
    $tables = createTables($pdo);
    
    // إدراج البيانات التجريبية
    $dataResult = insertSampleData($pdo);
    
    // النتيجة النهائية
    echo json_encode([
        'success' => true,
        'message' => 'تم إعداد قاعدة البيانات بنجاح',
        'details' => [
            'tables_created' => $tables,
            'sample_data' => $dataResult,
            'database_info' => [
                'host' => getenv('DB_HOST'),
                'database' => getenv('DB_NAME'),
                'user' => getenv('DB_USER')
            ]
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>