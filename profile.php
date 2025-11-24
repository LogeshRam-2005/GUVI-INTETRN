<?php
header('Content-Type: application/json');
include 'config.php';

$session_id = $_REQUEST['session_id'] ?? '';

if (empty($session_id)) {
    echo json_encode(['success' => false, 'message' => 'Session ID required']);
    exit;
}

$user_id = $session_store->get($session_id);

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid session']);
    exit;
}

if (!$mongo_db) {
    echo json_encode(['success' => false, 'message' => 'Profile database not available']);
    exit;
}

$profiles_collection = $mongo_db->profiles;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get profile
    $profile = $profiles_collection->findOne(['user_id' => (int)$user_id]);
    if ($profile) {
        echo json_encode(['success' => true, 'profile' => ['full_name' => $profile['full_name'], 'bio' => $profile['bio']]]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Profile not found']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update profile
    $full_name = $_POST['full_name'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $profiles_collection->updateOne(
        ['user_id' => (int)$user_id],
        ['$set' => ['full_name' => $full_name, 'bio' => $bio]],
        ['upsert' => true]
    );
    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>