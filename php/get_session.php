<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['logged_in' => false]);
    exit;
}

echo json_encode([
    'logged_in' => true,
    'user_id' => $_SESSION['user_id'],
    'full_name' => $_SESSION['full_name'] ?? 'Unknown',
    'email' => $_SESSION['email'] ?? '',
    'user_type' => $_SESSION['user_type'] ?? 'student',
    'is_admin' => ($_SESSION['user_type'] === 'admin'),
    'is_advisor' => ($_SESSION['user_type'] === 'admin' || $_SESSION['user_type'] === 'advisor')
]);
?>