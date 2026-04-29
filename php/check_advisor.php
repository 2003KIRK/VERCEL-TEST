<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['is_advisor' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if user exists in advisors table
$query = "SELECT id, full_name, title FROM advisors WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$advisor = $result->fetch_assoc();

if ($advisor) {
    echo json_encode([
        'is_advisor' => true,
        'advisor_id' => $advisor['id'],
        'advisor_name' => $advisor['full_name']
    ]);
} else {
    echo json_encode(['is_advisor' => false]);
}
?>