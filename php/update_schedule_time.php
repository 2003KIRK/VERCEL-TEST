<?php
include 'config.php';
header('Content-Type: application/json');

// Verify session
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

// Store original session data
$original_session = $_SESSION;

// Check if user is admin or advisor
$check_query = "SELECT id, full_name, role FROM advisors WHERE id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Only admins can update schedule']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);
$month = intval($data['month']);
$start_time = $data['start_time'];
$end_time = $data['end_time'];

if (!$month || !$start_time || !$end_time) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Create system_settings table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($create_table);

// Update schedule times
$start_key = "schedule_start_time_month_" . $month;
$end_key = "schedule_end_time_month_" . $month;

// Insert or update start time
$query = "INSERT INTO system_settings (setting_key, setting_value, description) 
          VALUES (?, ?, ?) 
          ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)";
$stmt = $conn->prepare($query);
$desc = "Start time for month " . $month . " (set by " . $admin['full_name'] . ")";
$stmt->bind_param("sss", $start_key, $start_time, $desc);
$stmt->execute();

// Insert or update end time
$stmt = $conn->prepare($query);
$desc = "End time for month " . $month . " (set by " . $admin['full_name'] . ")";
$stmt->bind_param("sss", $end_key, $end_time, $desc);
$stmt->execute();

// CRITICAL: Restore original session data (prevent corruption)
$_SESSION = $original_session;

// Log the update
error_log("Admin " . $admin['full_name'] . " (ID: " . $admin['id'] . ") updated schedule for month $month: $start_time - $end_time");

echo json_encode(['success' => true, 'message' => 'Schedule time updated successfully for all students']);
?>