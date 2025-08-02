<?php
/**
 * إعدادات الخادم للنشر على خوادم مختلفة
 */

// كشف نوع الخادم
function detectServerType() {
    $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? '';
    $httpHost = $_SERVER['HTTP_HOST'] ?? '';
    
    // Vercel
    if (strpos($httpHost, 'vercel.app') !== false || 
        isset($_ENV['VERCEL']) || getenv('VERCEL')) {
        return 'vercel';
    }
    
    // Heroku
    if (isset($_ENV['DYNO']) || getenv('DYNO')) {
        return 'heroku';
    }
    
    // 000webhost
    if (strpos($httpHost, '000webhostapp.com') !== false) {
        return '000webhost';
    }
    
    // InfinityFree
    if (strpos($httpHost, 'infinityfreeapp.com') !== false || 
        strpos($httpHost, 'epizy.com') !== false) {
        return 'infinityfree';
    }
    
    // Netlify
    if (strpos($httpHost, 'netlify.app') !== false) {
        return 'netlify';
    }
    
    // cPanel
    if (strpos($serverSoftware, 'cPanel') !== false) {
        return 'cpanel';
    }
    
    // Apache
    if (strpos($serverSoftware, 'Apache') !== false) {
        return 'apache';
    }
    
    // Nginx
    if (strpos($serverSoftware, 'nginx') !== false) {
        return 'nginx';
    }
    
    return 'unknown';
}

// الحصول على إعدادات قاعدة البيانات حسب نوع الخادم
function getDatabaseConfig($serverType) {
    switch ($serverType) {
        case 'vercel':
            // Vercel مع قاعدة بيانات خارجية (PlanetScale, Railway, etc.)
            return [
                'host' => getenv('DB_HOST') ?: 'localhost',
                'dbname' => getenv('DB_NAME') ?: 'store_db',
                'username' => getenv('DB_USER') ?: 'root',
                'password' => getenv('DB_PASS') ?: '',
                'port' => getenv('DB_PORT') ?: '3306'
            ];
            
        case 'heroku':
            // Heroku ClearDB
            $url = parse_url(getenv('CLEARDB_DATABASE_URL') ?: getenv('DATABASE_URL'));
            return [
                'host' => $url['host'] ?? 'localhost',
                'dbname' => ltrim($url['path'], '/'),
                'username' => $url['user'] ?? 'root',
                'password' => $url['pass'] ?? ''
            ];
            
        case '000webhost':
            return [
                'host' => getenv('DB_HOST') ?: 'localhost',
                'dbname' => getenv('DB_NAME') ?: 'id21234567_store_db',
                'username' => getenv('DB_USER') ?: 'id21234567_user',
                'password' => getenv('DB_PASS') ?: ''
            ];
            
        case 'infinityfree':
            return [
                'host' => getenv('DB_HOST') ?: 'sql123.infinityfree.com',
                'dbname' => getenv('DB_NAME') ?: 'if0_12345678_store_db',
                'username' => getenv('DB_USER') ?: 'if0_12345678',
                'password' => getenv('DB_PASS') ?: ''
            ];
            
        default:
            return [
                'host' => getenv('DB_HOST') ?: 'localhost',
                'dbname' => getenv('DB_NAME') ?: 'store_db',
                'username' => getenv('DB_USER') ?: 'root',
                'password' => getenv('DB_PASS') ?: ''
            ];
    }
}

// الحصول على URL الأساسي للموقع
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = dirname($_SERVER['SCRIPT_NAME']);
    
    return $protocol . '://' . $host . $path;
}

// إعدادات خاصة بكل خادم
function getServerSpecificSettings($serverType) {
    $settings = [
        'timezone' => 'Asia/Riyadh',
        'charset' => 'utf8mb4',
        'error_reporting' => false,
        'display_errors' => false
    ];
    
    switch ($serverType) {
        case 'heroku':
            $settings['error_reporting'] = true;
            $settings['display_errors'] = false;
            break;
            
        case '000webhost':
            $settings['error_reporting'] = false;
            $settings['display_errors'] = false;
            break;
            
        case 'infinityfree':
            $settings['error_reporting'] = false;
            $settings['display_errors'] = false;
            break;
            
        default:
            $settings['error_reporting'] = true;
            $settings['display_errors'] = true;
            break;
    }
    
    return $settings;
}

// تطبيق الإعدادات
function applyServerSettings() {
    $serverType = detectServerType();
    $settings = getServerSpecificSettings($serverType);
    
    // تطبيق إعدادات PHP
    date_default_timezone_set($settings['timezone']);
    
    if ($settings['error_reporting']) {
        error_reporting(E_ALL);
    } else {
        error_reporting(0);
    }
    
    ini_set('display_errors', $settings['display_errors'] ? '1' : '0');
    
    return [
        'server_type' => $serverType,
        'settings' => $settings,
        'database_config' => getDatabaseConfig($serverType),
        'base_url' => getBaseUrl()
    ];
}

// إذا تم استدعاء الملف مباشرة
if (basename($_SERVER['PHP_SELF']) === 'server-config.php') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(applyServerSettings(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>