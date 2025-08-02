<?php
header('Content-Type: application/json; charset=utf-8');

// اختبار جاهزية الموقع للنشر
$tests = [];

// 1. اختبار إصدار PHP
$tests['php_version'] = [
    'name' => 'إصدار PHP',
    'status' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'message' => 'PHP ' . PHP_VERSION . (version_compare(PHP_VERSION, '7.4.0', '>=') ? ' ✓' : ' ✗ (يتطلب 7.4+)')
];

// 2. اختبار امتدادات PHP المطلوبة
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    $tests['ext_' . $ext] = [
        'name' => "امتداد $ext",
        'status' => extension_loaded($ext),
        'message' => extension_loaded($ext) ? "✓ متوفر" : "✗ غير متوفر"
    ];
}

// 3. اختبار الملفات المطلوبة
$required_files = [
    'config/database.php',
    'api/products.php',
    'api/cart.php',
    'api/orders.php',
    'api/reviews.php',
    'public/index.html',
    'public/styles.css',
    'public/script.js'
];

foreach ($required_files as $file) {
    $tests['file_' . str_replace(['/', '.'], '_', $file)] = [
        'name' => "ملف $file",
        'status' => file_exists($file),
        'message' => file_exists($file) ? "✓ موجود" : "✗ مفقود"
    ];
}

// 4. اختبار قاعدة البيانات
try {
    require_once 'config/database.php';
    $database = new Database();
    $db_test = $database->testConnection();
    $tests['database'] = [
        'name' => 'اتصال قاعدة البيانات',
        'status' => $db_test,
        'message' => $db_test ? "✓ متصل" : "✗ فشل الاتصال"
    ];
} catch (Exception $e) {
    $tests['database'] = [
        'name' => 'اتصال قاعدة البيانات',
        'status' => false,
        'message' => "✗ خطأ: " . $e->getMessage()
    ];
}

// 5. اختبار صلاحيات الكتابة
$writable_dirs = ['setup/', 'api/'];
foreach ($writable_dirs as $dir) {
    $tests['write_' . str_replace('/', '_', $dir)] = [
        'name' => "صلاحية الكتابة في $dir",
        'status' => is_writable($dir),
        'message' => is_writable($dir) ? "✓ قابل للكتابة" : "✗ غير قابل للكتابة"
    ];
}

// حساب النتيجة الإجمالية
$total_tests = count($tests);
$passed_tests = count(array_filter($tests, function($test) { return $test['status']; }));
$success_rate = ($passed_tests / $total_tests) * 100;

$result = [
    'success' => $success_rate >= 80,
    'success_rate' => round($success_rate, 2),
    'passed' => $passed_tests,
    'total' => $total_tests,
    'tests' => $tests,
    'message' => $success_rate >= 80 ? 
        "✅ الموقع جاهز للنشر! ($passed_tests/$total_tests اختبار نجح)" :
        "⚠️ يحتاج إصلاحات قبل النشر ($passed_tests/$total_tests اختبار نجح)",
    'recommendations' => $success_rate < 80 ? [
        'تأكد من تثبيت PHP 7.4 أو أحدث',
        'فعّل امتدادات PHP المطلوبة',
        'تحقق من إعدادات قاعدة البيانات',
        'اضبط صلاحيات الملفات والمجلدات'
    ] : [
        'الموقع جاهز للنشر!',
        'لا تنس تحديث إعدادات قاعدة البيانات للخادم الجديد',
        'قم بتشغيل setup/create_database.php بعد النشر'
    ]
];

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>