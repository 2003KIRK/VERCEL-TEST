<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Not logged in'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user details including required_hours
$user_query = "SELECT id, full_name, username, email, advisor, position, school, required_hours FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if (!$user_result) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $conn->error
    ]);
    exit;
}

if ($user_result->num_rows == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'User not found'
    ]);
    exit;
}

$user_data = $user_result->fetch_assoc();

// Get required hours from database (no hardcoding!)
$required_hours = $user_data['required_hours'] ?? 500;

// Calculate completed hours from attendance_logs
$completed_query = "SELECT SUM(total_hours_rendered) as total_completed FROM attendance_logs WHERE user_id = ?";
$stmt = $conn->prepare($completed_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$completed_result = $stmt->get_result();
$completed_row = $completed_result->fetch_assoc();
$completed_hours = round($completed_row['total_completed'] ?? 0, 2);

// Calculate remaining hours
$remaining_hours = max(0, $required_hours - $completed_hours);

// Get quick actions (if you have a quick_actions table)
$quick_actions = [];
$quick_actions_query = "SELECT id, action_name, is_completed FROM quick_actions WHERE user_id = ? ORDER BY id LIMIT 2";
$stmt = $conn->prepare($quick_actions_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$quick_actions_result = $stmt->get_result();

if ($quick_actions_result && $quick_actions_result->num_rows > 0) {
    while ($row = $quick_actions_result->fetch_assoc()) {
        $quick_actions[] = $row;
    }
} else {
    // Default quick actions if none exist
    $quick_actions = [
        ['id' => 1, 'action_name' => 'Submit Requirements', 'is_completed' => 0],
        ['id' => 2, 'action_name' => 'Complete Weekly Report', 'is_completed' => 0]
    ];
}

// Get recent records from attendance_logs
$recent_records = [];
$recent_records_query = "SELECT log_date as date, status as record_type, 
                         CASE 
                            WHEN time_out IS NOT NULL THEN 'Completed'
                            WHEN time_in IS NOT NULL THEN 'Timed In'
                            ELSE 'Not Started'
                         END as status
                         FROM attendance_logs 
                         WHERE user_id = ? 
                         ORDER BY log_date DESC 
                         LIMIT 5";
$stmt = $conn->prepare($recent_records_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_records_result = $stmt->get_result();

if ($recent_records_result && $recent_records_result->num_rows > 0) {
    while ($row = $recent_records_result->fetch_assoc()) {
        $recent_records[] = $row;
    }
} else {
    // Sample data if no records exist
    $recent_records = [
        ['date' => date('m/d/Y'), 'record_type' => 'Attendance', 'status' => 'Not Started'],
        ['date' => date('m/d/Y', strtotime('-1 day')), 'record_type' => 'Attendance', 'status' => 'Not Started']
    ];
}

// Return all data
echo json_encode([
    'success' => true,
    'user' => [
        'id' => $user_data['id'],
        'full_name' => $user_data['full_name'],
        'username' => $user_data['username'],
        'email' => $user_data['email'],
        'advisor' => $user_data['advisor'],
        'position' => $user_data['position'],
        'school' => $user_data['school'],
        'required_hours' => $required_hours
    ],
    'summary' => [
        'required' => $required_hours,
        'completed' => $completed_hours,
        'remaining' => $remaining_hours
    ],
    'quick_actions' => $quick_actions,
    'recent_records' => $recent_records
]);

$conn->close();
?>