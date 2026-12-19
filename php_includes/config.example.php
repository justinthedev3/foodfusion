<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_SERVER', '127.0.0.1');     
define('DB_USERNAME', 'root');        
define('DB_PASSWORD', '');  
define('DB_NAME', 'foodfusion_db');    

define('BASE_URL', 'http://localhost/foodfusion/'); 

define('PROJECT_ROOT_PATH', dirname(__DIR__));
define('UPLOADS_PATH', __DIR__ . '/../assets/uploads/');

define('UPLOADS_URL', BASE_URL . 'assets/uploads/');

define('SITE_NAME', 'FoodFusion');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$dsn = "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                  
];

try {
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
} catch (PDOException $e) {

    echo "<div style='font-family: Arial, sans-serif; border: 2px solid red; padding: 15px; margin: 20px; background-color: #ffe0e0;'>";
    echo "<h2>Database Connection Failed!</h2>";
    echo "<p><strong>Error:</strong> Could not connect to the database.</p>";
    echo "<p><strong>Details:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Please check:</strong></p>";
    echo "<ul>";
    echo "<li>Is your MySQL server (like XAMPP or MAMP) running?</li>";
    echo "<li>Are the DB_SERVER, DB_USERNAME, DB_PASSWORD, and DB_NAME settings in <code>php_includes/config.php</code> correct?</li>";
    echo "<li>Does the database '<code>" . DB_NAME . "</code>' exist?</li>";
    echo "<li>Does the user '<code>" . DB_USERNAME . "</code>' have permission to access it with the given password?</li>";
    echo "</ul>";
    echo "</div>";
    exit; 
}

if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, 
        'path' => '/',   
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_name('FoodFusionSessID');
    session_start();
}

try {
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
} catch (PDOException $e) {

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'CRITICAL: Database connection failed.',
        'error_details' => $e->getMessage() 
    ]);
    exit;
}

require_once __DIR__ . '/functions.php';
?>