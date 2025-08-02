<?php
/**
 * فحص شامل لجاهزية الموقع للنشر
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فحص جاهزية النشر</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .check-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #ddd;
        }
        .check-item.success {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .check-item.error {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .check-item.warning {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
        }
        .status.success { background: #28a745; }
        .status.error { background: #dc3545; }
        .status.warning { background: #ffc107; color: #333; }
        .summary {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .summary.ready {
            background: #d4edda;
            color: #155724;
        }
        .summary.not-ready {
            background: #f8d7da;
            color: #721c24;
        }
        .next-steps {
            margin-top: 20px;
            padding: 20px;
            background: #e9ecef;
            border-radius: 10px;
        }
        .next-steps h3 {
            margin-top: 0;
            color: #495057;
        }
        .next-steps ol {
            margin: 0;
            padding-right: 20px;
        }
        .next-steps li {
            margin: 10px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 فحص جاهزية النشر</h1>
        
        <?php
        $checks = [];
        $errors = 0;
        $warnings = 0;
        
        // فحص إصدار PHP
        $phpVersion = PHP_VERSION;
        if (version_compare($phpVersion, '7.4.0', '>=')) {
            $checks[] = ['name' => 'إصدار PHP', 'status' => 'success', 'message' => "PHP $phpVersion ✓"];
        } else {
            $checks[] = ['name' => 'إصدار PHP', 'status' => 'error', 'message' => "PHP $phpVersion (مطلوب 7.4+)"];
            $errors++;
        }
        
        // فحص امتدادات PHP
        $extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
        foreach ($extensions as $ext) {
            if (extension_loaded($ext)) {
                $checks[] = ['name' => "امتداد $ext", 'status' => 'success', 'message' => 'متوفر ✓'];
            } else {
                $checks[] = ['name' => "امتداد $ext", 'status' => 'error', 'message' => 'غير متوفر ✗'];
                $errors++;
            }
        }
        
        // فحص الملفات المطلوبة
        $requiredFiles = [
            'index.php' => 'الصفحة الرئيسية',
            'config/database.php' => 'إعدادات قاعدة البيانات',
            'api/products.php' => 'API المنتجات',
            'api/cart.php' => 'API السلة',
            'api/orders.php' => 'API الطلبات',
            'api/reviews.php' => 'API التقييمات',
            'setup/create_database.php' => 'إعداد قاعدة البيانات',
            'public/styles.css' => 'ملف التنسيق',
            'public/script.js' => 'ملف JavaScript'
        ];
        
        foreach ($requiredFiles as $file => $description) {
            if (file_exists($file)) {
                $checks[] = ['name' => $description, 'status' => 'success', 'message' => 'موجود ✓'];
            } else {
                $checks[] = ['name' => $description, 'status' => 'error', 'message' => 'غير موجود ✗'];
                $errors++;
            }
        }
        
        // فحص الملفات الاختيارية
        $optionalFiles = [
            '.htaccess' => 'إعدادات Apache',
            '.env' => 'متغيرات البيئة',
            'composer.json' => 'اعتماديات PHP',
            'package.json' => 'معلومات المشروع'
        ];
        
        foreach ($optionalFiles as $file => $description) {
            if (file_exists($file)) {
                $checks[] = ['name' => $description, 'status' => 'success', 'message' => 'موجود ✓'];
            } else {
                $checks[] = ['name' => $description, 'status' => 'warning', 'message' => 'غير موجود (اختياري)'];
                $warnings++;
            }
        }
        
        // فحص الأذونات
        $directories = ['config/', 'api/', 'setup/', 'public/'];
        foreach ($directories as $dir) {
            if (is_dir($dir)) {
                if (is_readable($dir)) {
                    $checks[] = ['name' => "أذونات $dir", 'status' => 'success', 'message' => 'قابل للقراءة ✓'];
                } else {
                    $checks[] = ['name' => "أذونات $dir", 'status' => 'warning', 'message' => 'غير قابل للقراءة'];
                    $warnings++;
                }
            }
        }
        
        // فحص اتصال قاعدة البيانات
        try {
            include_once 'config/database.php';
            $database = new Database();
            $testResult = $database->testConnection();
            
            if ($testResult['success']) {
                $checks[] = ['name' => 'اتصال قاعدة البيانات', 'status' => 'success', 'message' => 'ناجح ✓'];
            } else {
                $checks[] = ['name' => 'اتصال قاعدة البيانات', 'status' => 'error', 'message' => 'فاشل ✗'];
                $errors++;
            }
        } catch (Exception $e) {
            $checks[] = ['name' => 'اتصال قاعدة البيانات', 'status' => 'error', 'message' => 'خطأ في الاتصال ✗'];
            $errors++;
        }
        
        // عرض النتائج
        foreach ($checks as $check) {
            echo "<div class='check-item {$check['status']}'>";
            echo "<span>{$check['name']}</span>";
            echo "<span class='status {$check['status']}'>{$check['message']}</span>";
            echo "</div>";
        }
        
        // الملخص
        $totalChecks = count($checks);
        $successCount = $totalChecks - $errors - $warnings;
        
        if ($errors == 0) {
            echo "<div class='summary ready'>";
            echo "🎉 الموقع جاهز للنشر!";
            echo "<br>نجح $successCount من $totalChecks فحص";
            if ($warnings > 0) {
                echo " (مع $warnings تحذير)";
            }
            echo "</div>";
            
            echo "<div class='next-steps'>";
            echo "<h3>الخطوات التالية:</h3>";
            echo "<ol>";
            echo "<li>ارفع جميع الملفات إلى الخادم</li>";
            echo "<li>أنشئ قاعدة بيانات MySQL</li>";
            echo "<li>عدّل إعدادات قاعدة البيانات</li>";
            echo "<li>شغّل سكريبت الإعداد</li>";
            echo "<li>اختبر الموقع</li>";
            echo "</ol>";
            echo "<a href='deploy.php' class='btn'>تشغيل النشر التلقائي</a>";
            echo "<a href='setup/create_database.php' class='btn'>إعداد قاعدة البيانات</a>";
            echo "</div>";
        } else {
            echo "<div class='summary not-ready'>";
            echo "❌ الموقع غير جاهز للنشر";
            echo "<br>يوجد $errors خطأ يجب إصلاحه";
            echo "</div>";
            
            echo "<div class='next-steps'>";
            echo "<h3>يجب إصلاح الأخطاء التالية:</h3>";
            echo "<ul>";
            foreach ($checks as $check) {
                if ($check['status'] == 'error') {
                    echo "<li>{$check['name']}: {$check['message']}</li>";
                }
            }
            echo "</ul>";
            echo "</div>";
        }
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="test-deployment.php" class="btn">اختبار مفصل</a>
            <a href="server-config.php" class="btn">معلومات الخادم</a>
            <a href="DEPLOY-QUICK.md" class="btn">دليل النشر السريع</a>
        </div>
    </div>
</body>
</html>