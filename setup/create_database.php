<?php
// إنشاء قاعدة البيانات والجداول
try {
    // الاتصال بـ MySQL بدون تحديد قاعدة بيانات
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // إنشاء قاعدة البيانات
    $pdo->exec("CREATE DATABASE IF NOT EXISTS store_db CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "تم إنشاء قاعدة البيانات بنجاح<br>";
    
    // الاتصال بقاعدة البيانات الجديدة
    $pdo = new PDO("mysql:host=localhost;dbname=store_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // إنشاء جدول المنتجات
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(100) NOT NULL,
        origin VARCHAR(100),
        grade VARCHAR(50),
        weight VARCHAR(50),
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول المنتجات بنجاح<br>";
    
    // إنشاء جدول المستخدمين
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول المستخدمين بنجاح<br>";
    
    // إنشاء جدول الطلبات
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        customer_name VARCHAR(100) NOT NULL,
        customer_email VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        customer_address TEXT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
        payment_method VARCHAR(50),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول الطلبات بنجاح<br>";
    
    // إنشاء جدول تفاصيل الطلبات
    $sql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول تفاصيل الطلبات بنجاح<br>";
    
    // إنشاء جدول سلة التسوق
    $sql = "CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        session_id VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول سلة التسوق بنجاح<br>";
    
    // إنشاء جدول التقييمات
    $sql = "CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_name VARCHAR(100) NOT NULL,
        rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "تم إنشاء جدول التقييمات بنجاح<br>";
    
    // مسح المنتجات القديمة
    $pdo->exec("DELETE FROM products");
    echo "تم مسح المنتجات القديمة<br>";
    
    // إدراج بيانات المنتجات الجديدة - خضروات ومخللات
    $products = [
        // خضروات طازجة
        ['بصل مصري', 'بصل مصري طازج عالي الجودة', 700.00, 'خضروات', 'مصر', 'طازج', '1 كيلو', 'onion.jpg'],
        ['بوليف عادي', 'بوليف عادي طازج', 300.00, 'خضروات', 'مصر', 'طازج', '1 كيلو', 'cauliflower.jpg'],
        ['بوليف فاخر', 'بوليف فاخر عالي الجودة', 400.00, 'خضروات', 'مصر', 'فاخر', '1 كيلو', 'cauliflower_premium.jpg'],
        ['حيار قشه مصري', 'خيار قشة مصري طازج', 715.00, 'خضروات', 'مصر', 'طازج', '1 كيلو', 'cucumber_egyptian.jpg'],
        ['خيار فكوك سليم', 'خيار فكوك سليم طازج', 500.00, 'خضروات', 'مصر', 'طازج', '1 كيلو', 'cucumber_smooth.jpg'],
        ['خيار قشه مستورد', 'خيار قشة مستورد عالي الجودة', 2400.00, 'خضروات', 'مستورد', 'ممتاز', '1 كيلو', 'cucumber_imported.jpg'],
        ['فلفل بلدي طنطاوي', 'فلفل بلدي من طنطا', 250.00, 'خضروات', 'مصر', 'بلدي', '1 كيلو', 'pepper_local.jpg'],
        ['فلفل مكسيكي', 'فلفل مكسيكي حار', 250.00, 'خضروات', 'المكسيك', 'حار', '1 كيلو', 'pepper_mexican.jpg'],
        ['فلفل هالبينو احمر واخضر', 'فلفل هالبينو متنوع الألوان', 400.00, 'خضروات', 'المكسيك', 'حار', '1 كيلو', 'pepper_jalapeno.jpg'],
        
        // زيتون ومخللات
        ['زيتون اخضر سليم', 'زيتون أخضر سليم عالي الجودة', 1300.00, 'مخللات', 'مصر', 'ممتاز', '1 كيلو', 'olive_green.jpg'],
        ['زيتون اخضر شرائح', 'زيتون أخضر مقطع شرائح', 1500.00, 'مخللات', 'مصر', 'ممتاز', '1 كيلو', 'olive_green_sliced.jpg'],
        ['زيتون اخضر محشي جزر', 'زيتون أخضر محشي بالجزر', 1600.00, 'مخللات', 'مصر', 'ممتاز', '1 كيلو', 'olive_green_carrot.jpg'],
        ['زيتون اسباني جامبو', 'زيتون إسباني حجم جامبو', 1700.00, 'مخللات', 'إسبانيا', 'جامبو', '1 كيلو', 'olive_spanish_jumbo.jpg'],
        ['زيتون اسباني سوبر', 'زيتون إسباني سوبر عالي الجودة', 1800.00, 'مخللات', 'إسبانيا', 'سوبر', '1 كيلو', 'olive_spanish_super.jpg'],
        ['زيتون اسود شرائح', 'زيتون أسود مقطع شرائح', 1400.00, 'مخللات', 'مصر', 'ممتاز', '1 كيلو', 'olive_black_sliced.jpg'],
        ['زيتون اسود شرائح طبيعي', 'زيتون أسود شرائح طبيعي', 1800.00, 'مخللات', 'مصر', 'طبيعي', '1 كيلو', 'olive_black_natural.jpg'],
        ['زيتون دولسي', 'زيتون دولسي مميز', 1400.00, 'مخللات', 'إيطاليا', 'مميز', '1 كيلو', 'olive_dolce.jpg'],
        ['زيتون كالاماتا جامبو', 'زيتون كالاماتا حجم جامبو', 2000.00, 'مخللات', 'اليونان', 'جامبو', '1 كيلو', 'olive_kalamata_jumbo.jpg'],
        ['زيتون كالاماتا سوبر', 'زيتون كالاماتا سوبر فاخر', 2300.00, 'مخللات', 'اليونان', 'سوبر', '1 كيلو', 'olive_kalamata_super.jpg'],
        ['زيتون كالاماتا مشرح زيت', 'زيتون كالاماتا مشرح بالزيت', 2500.00, 'مخللات', 'اليونان', 'فاخر', '1 كيلو', 'olive_kalamata_oil.jpg'],
        ['زيتون مشوي', 'زيتون مشوي بالأعشاب', 2000.00, 'مخللات', 'إيطاليا', 'مشوي', '1 كيلو', 'olive_grilled.jpg'],
        ['زيتون مفدغ زيت', 'زيتون مفدغ بالزيت', 1900.00, 'مخللات', 'مصر', 'ممتاز', '1 كيلو', 'olive_oil_cured.jpg'],
        
        // منتجات أخرى
        ['لوكس ساده وخلطه', 'لوكس سادة وخلطة متنوعة', 250.00, 'مكسرات', 'مصر', 'مخلوط', '1 كيلو', 'mixed_nuts.jpg'],
        ['ليمون مزبد', 'ليمون مزبد طازج', 250.00, 'خضروات', 'مصر', 'طازج', '1 كيلو', 'lemon_pickled.jpg']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, origin, grade, weight, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($products as $product) {
        $stmt->execute($product);
    }
    echo "تم إدراج المنتجات التجريبية بنجاح<br>";
    
    // إدراج تقييمات تجريبية
    $reviews = [
        ['أحمد محمد', 5, 'منتجات ممتازة وجودة عالية، أنصح بالتعامل معهم'],
        ['فاطمة علي', 4, 'خدمة جيدة وتوصيل سريع'],
        ['محمد حسن', 5, 'أفضل متجر للمنتجات الطبيعية'],
        ['سارة أحمد', 4, 'منتجات طازجة وأسعار مناسبة'],
        ['عبدالله خالد', 5, 'تعامل راقي وجودة ممتازة']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO reviews (customer_name, rating, comment) VALUES (?, ?, ?)");
    
    foreach ($reviews as $review) {
        $stmt->execute($review);
    }
    echo "تم إدراج التقييمات التجريبية بنجاح<br>";
    
    echo "<br><strong>تم إعداد قاعدة البيانات بنجاح!</strong>";
    
} catch(PDOException $e) {
    echo "خطأ: " . $e->getMessage();
}
?>