<?php
include 'config.php';
header('Content-Type: application/json');

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$admin_id = $_SESSION['user_id'];

// Verify this user is an admin/advisor
$check_query = "SELECT id, full_name, role FROM advisors WHERE id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Only advisors can update hours']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);
$student_id = isset($data['student_id']) ? intval($data['student_id']) : 0;
$required_hours = isset($data['required_hours']) ? intval($data['required_hours']) : 0;

if (!$student_id || $required_hours < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Update the student's required hours
$query = "UPDATE users SET required_hours = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $required_hours, $student_id);

if ($stmt->execute()) {
    error_log("Admin " . $admin['full_name'] . " updated student ID $student_id to $required_hours hours");
    echo json_encode(['success' => true, 'message' => 'Hours updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
?>