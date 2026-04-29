<?php
include 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $data['type'];
$current_date = date('Y-m-d');
$current_time = date('H:i:s');

// Get today's schedule start time from database
$schedule_start_time = getTodayScheduleStartTime($conn, $user_id);

// Check if already exists today
$check = $conn->query("SELECT * FROM attendance_logs WHERE user_id='$user_id' AND log_date='$current_date'");
$row = $check->fetch_assoc();

if ($type === 'time_in') {
    // Check if already timed in
    if ($row && $row['time_in']) {
        echo json_encode([
            "success" => false, 
            "message" => "❌ You already timed in today at " . date('h:i A', strtotime($row['time_in']))
        ]);
        exit;
    }
    
    // Check if today is a work day
    $work_check = $conn->query("SELECT work_type FROM weekly_schedule 
                                WHERE user_id='$user_id' 
                                AND month='" . date('F') . "' 
                                AND year='" . date('Y') . "' 
                                AND date_number='" . date('j') . "'");
    $work_day = $work_check->fetch_assoc();
    
    if ($work_day && ($work_day['work_type'] == 'Rest' || $work_day['work_type'] == 'Weekend')) {
        echo json_encode([
            "success" => false,
            "message" => "❌ Today is your Rest Day. No attendance required."
        ]);
        exit;
    }
    
    // Determine if late (compare with schedule start time)
    $is_late = false;
    $late_minutes = 0;
    $status = "On Time";
    
    // Convert times to comparable format
    $current_time_obj = DateTime::createFromFormat('H:i:s', $current_time);
    $start_time_obj = DateTime::createFromFormat('H:i:s', $schedule_start_time);
    
    if ($current_time_obj > $start_time_obj) {
        $is_late = true;
        $interval = $current_time_obj->diff($start_time_obj);
        $late_minutes = ($interval->h * 60) + $interval->i;
        $status = "Late";
    }
    
    // Insert attendance record
    $insert = $conn->query("INSERT INTO attendance_logs 
                           (user_id, log_date, time_in, status, is_late, late_minutes, schedule_start_time) 
                           VALUES 
                           ('$user_id','$current_date','$current_time','$status', " . ($is_late ? 1 : 0) . ", '$late_minutes', '$schedule_start_time')");
    
    if ($insert) {
        $message = $is_late ? "⚠️ Time In recorded (LATE by {$late_minutes} minutes. Schedule started at " . date('h:i A', strtotime($schedule_start_time)) . ")" : "✅ Time In recorded (ON TIME at " . date('h:i A', strtotime($current_time)) . ")";
        echo json_encode([
            "success" => true,
            "message" => $message,
            "status" => $status,
            "time_in" => date('h:i A', strtotime($current_time)),
            "schedule_start" => date('h:i A', strtotime($schedule_start_time)),
            "is_late" => $is_late,
            "late_minutes" => $late_minutes,
            "server_time" => date('h:i A')
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $conn->error]);
    }
}

if ($type === 'time_out') {
    // Check if there's an active time-in
    if (!$row || !$row['time_in']) {
        echo json_encode(["success" => false, "message" => "❌ You haven't timed in today yet"]);
        exit;
    }
    
    // Check if already timed out
    if ($row['time_out']) {
        echo json_encode([
            "success" => false, 
            "message" => "❌ You already timed out at " . date('h:i A', strtotime($row['time_out']))
        ]);
        exit;
    }
    
    // Calculate total hours rendered
    $time_in = $row['time_in'];
    $time_in_ts = strtotime($time_in);
    $time_out_ts = strtotime($current_time);
    
    // Calculate total minutes and hours
    $total_minutes = ($time_out_ts - $time_in_ts) / 60;
    $total_hours = floor($total_minutes / 60);
    $remaining_minutes = $total_minutes % 60;
    $total_hours_decimal = round($total_minutes / 60, 2);
    
    // Format for display
    $hours_rendered = sprintf("%d hours %d minutes", $total_hours, $remaining_minutes);
    
    // Determine status based on completion (8 hours = 480 minutes)
    if ($total_minutes >= 480) {
        $status = "Completed (Full Day)";
    } elseif ($total_minutes > 0) {
        $status = "Completed (Partial)";
    } else {
        $status = "Completed";
    }
    
    // Update the record with time_out and hours
    $update = $conn->query("UPDATE attendance_logs 
                           SET time_out='$current_time', 
                               status='$status',
                               total_hours_rendered='$total_hours_decimal',
                               total_minutes='$total_minutes'
                           WHERE user_id='$user_id' AND log_date='$current_date'");
    
    if ($update) {
        echo json_encode([
            "success" => true,
            "message" => "✅ Time Out recorded",
            "time_in" => date('h:i A', strtotime($time_in)),
            "time_out" => date('h:i A', strtotime($current_time)),
            "hours_rendered" => $hours_rendered,
            "total_hours" => $total_hours_decimal,
            "is_complete_day" => ($total_minutes >= 480),
            "server_time" => date('h:i A')
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $conn->error]);
    }
}
?>