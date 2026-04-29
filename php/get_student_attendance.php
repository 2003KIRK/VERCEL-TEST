<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if (!$student_id) {
    echo json_encode(['success' => false, 'message' => 'Student ID required']);
    exit;
}

// Get student info
$student_query = "SELECT full_name FROM users WHERE id = ?";
$stmt = $conn->prepare($student_query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student_result = $stmt->get_result();
$student = $student_result->fetch_assoc();

if (!$student) {
    echo json_encode(['success' => false, 'message' => 'Student not found']);
    exit;
}

// Get attendance logs
$logs_query = "SELECT 
                    log_date, 
                    time_in, 
                    time_out, 
                    status,
                    is_late,
                    late_minutes,
                    total_hours_rendered,
                    DATE_FORMAT(log_date, '%W') as day_of_week,
                    DATE_FORMAT(time_in, '%h:%i %p') as time_in_formatted,
                    DATE_FORMAT(time_out, '%h:%i %p') as time_out_formatted
                FROM attendance_logs 
                WHERE user_id = ?
                ORDER BY log_date DESC";

$stmt = $conn->prepare($logs_query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$logs_result = $stmt->get_result();

$logs = [];
$total_hours = 0;
$late_count = 0;
$total_days = 0;

while ($row = $logs_result->fetch_assoc()) {
    if ($row['total_hours_rendered'] > 0) {
        $total_hours += $row['total_hours_rendered'];
        $total_days++;
    }
    if ($row['is_late'] == 1) {
        $late_count++;
    }
    
    // Format hours display
    if ($row['total_hours_rendered'] > 0) {
        $hours = floor($row['total_hours_rendered']);
        $minutes = round(($row['total_hours_rendered'] - $hours) * 60);
        $row['hours_display'] = "{$hours}h {$minutes}m";
    } else {
        $row['hours_display'] = '—';
    }
    
    $logs[] = $row;
}

// Calculate summary
$total_hours_formatted = floor($total_hours) . "h " . round(($total_hours - floor($total_hours)) * 60) . "m";
$attendance_rate = $total_days > 0 ? round(($total_days - $late_count) / $total_days * 100, 1) : 0;

echo json_encode([
    'success' => true,
    'student_name' => $student['full_name'],
    'logs' => $logs,
    'summary' => [
        'total_days_worked' => $total_days,
        'total_hours_rendered' => $total_hours,
        'total_hours_formatted' => $total_hours_formatted,
        'late_count' => $late_count,
        'attendance_rate' => $attendance_rate
    ]
]);
?>