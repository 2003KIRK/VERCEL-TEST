<?php
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's required hours from users table
$user_query = "SELECT required_hours FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data = $user_result->fetch_assoc();
$required_hours = $user_data['required_hours'] ?? 500; // Default to 500 if not set

// Get all attendance logs with computed total hours
$result = $conn->query("
    SELECT 
        id,
        log_date, 
        time_in, 
        time_out, 
        status,
        is_late,
        late_minutes,
        total_hours_rendered,
        total_minutes,
        schedule_start_time,
        DATE_FORMAT(log_date, '%W') as day_of_week,
        DATE_FORMAT(log_date, '%Y-%m-%d') as formatted_date
    FROM attendance_logs
    WHERE user_id = '$user_id'
    ORDER BY log_date DESC
");

$logs = [];
$total_hours_all = 0;
$late_count = 0;
$on_time_count = 0;
$total_days = 0;

while ($row = $result->fetch_assoc()) {
    // Format time for display
    if ($row['time_in']) {
        $row['time_in_formatted'] = date('h:i A', strtotime($row['time_in']));
    } else {
        $row['time_in_formatted'] = '—';
    }
    
    if ($row['time_out']) {
        $row['time_out_formatted'] = date('h:i A', strtotime($row['time_out']));
    } else {
        $row['time_out_formatted'] = '—';
    }
    
    if ($row['schedule_start_time']) {
        $row['schedule_start_formatted'] = date('h:i A', strtotime($row['schedule_start_time']));
    } else {
        $row['schedule_start_formatted'] = '—';
    }
    
    // Calculate total hours if not already calculated
    if ($row['total_hours_rendered'] > 0) {
        $total_hours_all += floatval($row['total_hours_rendered']);
        $total_days++;
    } else if ($row['time_in'] && $row['time_out']) {
        $time_in_ts = strtotime($row['time_in']);
        $time_out_ts = strtotime($row['time_out']);
        $total_minutes = ($time_out_ts - $time_in_ts) / 60;
        $total_hours = $total_minutes / 60;
        $total_hours_all += $total_hours;
        $total_days++;
    }
    
    if ($row['is_late'] == 1) {
        $late_count++;
    } else if ($row['status'] == 'On Time' || ($row['time_in'] && !$row['is_late'])) {
        $on_time_count++;
    }
    
    // Format hours for display
    if ($row['total_hours_rendered'] > 0) {
        $hours_val = $row['total_hours_rendered'];
        $hours = floor($hours_val);
        $minutes = round(($hours_val - $hours) * 60);
        $row['hours_display'] = "{$hours}h {$minutes}m";
    } else if ($row['time_in'] && $row['time_out']) {
        $time_in_ts = strtotime($row['time_in']);
        $time_out_ts = strtotime($row['time_out']);
        $total_minutes = ($time_out_ts - $time_in_ts) / 60;
        $hours_val = $total_minutes / 60;
        $hours = floor($hours_val);
        $minutes = round(($hours_val - $hours) * 60);
        $row['hours_display'] = "{$hours}h {$minutes}m";
        $row['total_hours_rendered'] = $hours_val;
    } else {
        $row['hours_display'] = '—';
    }
    
    $logs[] = $row;
}

// Calculate summary
$total_days_worked = $total_days;
$attendance_rate = $total_days_worked > 0 ? round(($on_time_count / $total_days_worked) * 100, 1) : 0;

// Get today's record and schedule
$today = date('Y-m-d');
$today_record = null;
foreach ($logs as $log) {
    if ($log['log_date'] == $today) {
        $today_record = $log;
        break;
    }
}

// Get today's schedule start time
$today_schedule_start = getTodayScheduleStartTime($conn, $user_id);

echo json_encode([
    "success" => true,
    "logs" => $logs,
    "today" => $today_record,
    "server_time" => date('h:i A'),
    "server_date" => date('Y-m-d'),
    "today_schedule_start" => date('h:i A', strtotime($today_schedule_start)),
    "required_hours" => $required_hours, // Added this line
    "summary" => [
        "total_days_worked" => $total_days_worked,
        "total_hours_rendered" => round($total_hours_all, 2),
        "total_hours_formatted" => floor($total_hours_all) . "h " . round(($total_hours_all - floor($total_hours_all)) * 60) . "m",
        "late_count" => $late_count,
        "on_time_count" => $on_time_count,
        "attendance_rate" => $attendance_rate,
        "company_start_time" => date('h:i A', strtotime($today_schedule_start))
    ]
]);
?>