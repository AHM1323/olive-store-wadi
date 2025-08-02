<?php
// تضمين إعدادات الخادم
require_once __DIR__ . '/../server-config.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        // الحصول على إعدادات قاعدة البيانات حسب نوع الخادم
        $serverConfig = applyServerSettings();
        $dbConfig = $serverConfig['database_config'];
        
        $this->host = $dbConfig['host'];
        $this->db_name = $dbConfig['dbname'];
        $this->username = $dbConfig['username'];
        $this->password = $dbConfig['password'];
    }

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                    PDO::ATTR_PERSISTENT => false,
                    PDO::ATTR_TIMEOUT => 30
                ]
            );
            
            // تعيين المنطقة الزمنية
            $this->conn->exec("SET time_zone = '+03:00'");
            
        } catch(PDOException $exception) {
            // تسجيل الخطأ
            error_log("Database connection error: " . $exception->getMessage());
            
            // في بيئة الإنتاج، لا نعرض تفاصيل الخطأ
            if (getenv('APP_ENV') === 'production' || !getenv('APP_DEBUG')) {
                throw new Exception("خطأ في الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.");
            } else {
                throw new Exception("خطأ في الاتصال بقاعدة البيانات: " . $exception->getMessage());
            }
        }

        return $this->conn;
    }
    
    // دالة للتحقق من حالة الاتصال
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            $stmt = $conn->query("SELECT 1");
            return ['success' => true, 'message' => 'الاتصال بقاعدة البيانات ناجح'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    // دالة للحصول على معلومات قاعدة البيانات
    public function getDatabaseInfo() {
        return [
            'host' => $this->host,
            'database' => $this->db_name,
            'username' => $this->username,
            'charset' => 'utf8mb4'
        ];
    }
}
?>