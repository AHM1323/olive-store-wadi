<?php
/**
 * ملف النشر والإعداد التلقائي
 * يقوم بإعداد الموقع تلقائياً على الخادم الحقيقي
 */

header('Content-Type: application/json; charset=utf-8');

// التحقق من متطلبات PHP
function checkPHPRequirements() {
    $requirements = [
        'php_version' => version_compare(PHP_VERSION, '7.4.0', '>='),
        'pdo' => extension_loaded('pdo'),
        'pdo_mysql' => extension_loaded('pdo_mysql'),
        'json' => extension_loaded('json'),
        'mbstring' => extension_loaded('mbstring')
    ];
    
    return $requirements;
}

// إنشاء ملف .env من .env.example
function createEnvFile() {
    if (!file_exists('.env') && file_exists('.env.example')) {
        copy('.env.example', '.env');
        return true;
    }
    return file_exists('.env');
}

// إنشاء ملف .htaccess إذا لم يكن موجوداً
function createHtaccess() {
    if (!file_exists('.htaccess')) {
        $htaccess = '# إعدادات Apache للمتجر الإلكتروني
RewriteEngine On

# إعادة توجيه الصفحة الرئيسية
RewriteRule ^$ index.php [L]

# ضغط الملفات
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# تحديد مدة انتهاء الصلاحية للملفات الثابتة
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/svg+xml "access plus 1 month"
</IfModule>

# منع الوصول للملفات الحساسة
<Files ".htaccess">
    Order allow,deny
    Deny from all
</Files>

<Files "*.ini">
    Order allow,deny
    Deny from all
</Files>

<Files ".env">
    Order allow,deny
    Deny from all
</Files>

# إعدادات CORS للـ API
<IfModule mod_headers.c>
    Header always set Access-Control-Allow-Origin "*"
    Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
    Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-Requested-With"
</IfModule>';
        
        file_put_contents('.htaccess', $htaccess);
        return true;
    }
    return true;
}

// التحقق من الأذونات
function checkPermissions() {
    $directories = ['config/', 'api/', 'setup/'];
    $permissions = [];
    
    foreach ($directories as $dir) {
        if (is_dir($dir)) {
            $permissions[$dir] = is_writable($dir);
        }
    }
    
    return $permissions;
}

// إعداد قاعدة البيانات
function setupDatabase() {
    try {
        // محاولة تشغيل سكريبت إنشاء قاعدة البيانات
        if (file_exists('setup/create_database.php')) {
            ob_start();
            include 'setup/create_database.php';
            $output = ob_get_clean();
            return ['success' => true, 'message' => 'تم إنشاء قاعدة البيانات بنجاح'];
        } else {
            return ['success' => false, 'message' => 'ملف إنشاء قاعدة البيانات غير موجود'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'خطأ في إنشاء قاعدة البيانات: ' . $e->getMessage()];
    }
}

// الدالة الرئيسية للنشر
function deploy() {
    $result = [
        'success' => true,
        'steps' => [],
        'errors' => []
    ];
    
    // 1. التحقق من متطلبات PHP
    $phpReqs = checkPHPRequirements();
    $result['steps']['php_requirements'] = $phpReqs;
    
    foreach ($phpReqs as $req => $status) {
        if (!$status) {
            $result['success'] = false;
            $result['errors'][] = "متطلب PHP غير متوفر: $req";
        }
    }
    
    // 2. إنشاء ملف .env
    $envCreated = createEnvFile();
    $result['steps']['env_file'] = $envCreated;
    if (!$envCreated) {
        $result['errors'][] = 'فشل في إنشاء ملف .env';
    }
    
    // 3. إنشاء ملف .htaccess
    $htaccessCreated = createHtaccess();
    $result['steps']['htaccess'] = $htaccessCreated;
    
    // 4. التحقق من الأذونات
    $permissions = checkPermissions();
    $result['steps']['permissions'] = $permissions;
    
    // 5. إعداد قاعدة البيانات
    if ($result['success']) {
        $dbSetup = setupDatabase();
        $result['steps']['database'] = $dbSetup;
        if (!$dbSetup['success']) {
            $result['success'] = false;
            $result['errors'][] = $dbSetup['message'];
        }
    }
    
    return $result;
}

// تشغيل النشر
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $deployResult = deploy();
    
    // إضافة معلومات إضافية
    $deployResult['server_info'] = [
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'غير معروف',
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'غير معروف',
        'current_directory' => __DIR__
    ];
    
    echo json_encode($deployResult, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'يُسمح فقط بطلبات GET'
    ], JSON_UNESCAPED_UNICODE);
}
?>