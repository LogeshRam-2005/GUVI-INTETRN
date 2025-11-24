<?php
// SQLite connection for simplicity
$db_file = __DIR__ . '/../userdb.sqlite';

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]));
}

// MongoDB connection (optional)
$mongo_db = null;
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    try {
        require_once __DIR__ . '/../vendor/autoload.php';
        $mongo_client = new MongoDB\Client("mongodb://localhost:27017");
        $mongo_db = $mongo_client->user_profiles;
    } catch (Exception $e) {
        // MongoDB not available, continue without it
        error_log('MongoDB connection failed: ' . $e->getMessage());
    }
}

// Session storage (Redis or fallback)
$redis = null;
$session_store = null;
if (class_exists('Redis')) {
    try {
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        $session_store = $redis;
    } catch (Exception $e) {
        // Redis not available, use simple session
        error_log('Redis connection failed: ' . $e->getMessage());
    }
}
if (!$session_store) {
    require_once 'session.php';
    $session_store = new SimpleSession();
}
?>