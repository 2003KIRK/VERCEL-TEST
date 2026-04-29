<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

$action_id = mysqli_real_escape_string($conn, $_POST['action_id']);
$is_completed = mysqli_real_escape_string($conn, $_POST['is_completed']);

$query = "UPDATE quick_actions SET is_completed = $is_completed WHERE id = $action_id AND user_id = " . $_SESSION['user_id'];

if (mysqli_query($conn, $query)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}

mysqli_close($conn);
?>