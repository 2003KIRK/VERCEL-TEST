<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$month = isset($_GET['month']) ? intval($_GET['month']) : date('n');

// Create system_settings table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    mode ENUM('automatic', 'manual') DEFAULT 'automatic',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($create_table);

// Get mode for this month
$mode_key = "schedule_mode_month_" . $month;
$mode_query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
$stmt = $conn->prepare($mode_query);
$stmt->bind_param("s", $mode_key);
$stmt->execute();
$mode_result = $stmt->get_result();
$mode_row = $mode_result->fetch_assoc();
$mode = $mode_row ? $mode_row['setting_value'] : 'automatic';

// Get times if manual mode
$start_time = null;
$end_time = null;

if ($mode === 'manual') {
    $start_key = "schedule_start_time_month_" . $month;
    $end_key = "schedule_end_time_month_" . $month;
    
    $stmt = $conn->prepare($mode_query);
    $stmt->bind_param("s", $start_key);
    $stmt->execute();
    $start_result = $stmt->get_result();
    $start_row = $start_result->fetch_assoc();
    $start_time = $start_row ? $start_row['setting_value'] : '08:00';
    
    $stmt = $conn->prepare($mode_query);
    $stmt->bind_param("s", $end_key);
    $stmt->execute();
    $end_result = $stmt->get_result();
    $end_row = $end_result->fetch_assoc();
    $end_time = $end_row ? $end_row['setting_value'] : '17:00';
}

echo json_encode([
    'success' => true,
    'mode' => $mode,
    'start_time' => $start_time,
    'end_time' => $end_time
]);
?>