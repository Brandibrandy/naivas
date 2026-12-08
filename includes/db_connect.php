<?php
// includes/db_connect.php
$host = 'localhost';
$dbname = 'naivas_db';
$username = 'root'; 
$password = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log('Naivas database connection failed: ' . $e->getMessage());
    http_response_code(503);
    $_GET['code'] = 503;
    require __DIR__ . '/../pages/error.php';
    exit;
}
?>
