<?php
header('Content-Type: application/json');
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert into MySQL
$stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
try {
    $stmt->execute([$username, $email, $password_hash]);
    $user_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
    exit;
}

// Insert into MongoDB if available
if ($mongo_db) {
    $profiles_collection = $mongo_db->profiles;
    $profiles_collection->insertOne([
        'user_id' => (int)$user_id,
        'full_name' => '',
        'bio' => ''
    ]);
}

// Generate session_id and store in session store
$session_id = uniqid('session_', true);
$session_store->set($session_id, $user_id, 3600);

echo json_encode(['success' => true, 'message' => 'Registration successful', 'session_id' => $session_id]);
?>