<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tesda_attendance');

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 for proper encoding
mysqli_set_charset($conn, "utf8");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Set error reporting for development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define required hours
define('REQUIRED_HOURS', 500);

// Function to get today's schedule start time based on month (uses custom times from system_settings)
function getTodayScheduleStartTime($conn, $user_id) {
    $current_month = date('n'); // 1-12
    $current_year = date('Y');
    $current_date = date('j');
    
    // First check if there's a custom schedule time for this month
    $start_key = "schedule_start_time_month_" . $current_month;
    $end_key = "schedule_end_time_month_" . $current_month;
    
    $query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $start_key);
    $stmt->execute();
    $result = $stmt->get_result();
    $custom_start = $result->fetch_assoc();
    
    if ($custom_start) {
        return date('H:i:s', strtotime($custom_start['setting_value']));
    }
    
    // Fallback to schedule from weekly_schedule
    $month_name = date('F');
    $query = "SELECT time_slot, shift_type, work_type 
              FROM weekly_schedule 
              WHERE user_id = ? 
              AND month = ? 
              AND year = ? 
              AND date_number = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isii", $user_id, $month_name, $current_year, $current_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedule = $result->fetch_assoc();
    
    if ($schedule && $schedule['work_type'] == 'Onsite') {
        $time_slot = $schedule['time_slot'];
        $start_time = explode(' - ', $time_slot)[0];
        return date('H:i:s', strtotime($start_time));
    }
    
    // Default to 8:00 AM
    return '08:00:00';
}

// Function to get start time for a specific date
function getScheduleStartTimeForDate($conn, $user_id, $date) {
    $date_obj = new DateTime($date);
    $month_num = $date_obj->format('n');
    $month = $date_obj->format('F');
    $year = $date_obj->format('Y');
    $day = $date_obj->format('j');
    
    // First check custom schedule time for this month
    $start_key = "schedule_start_time_month_" . $month_num;
    $query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $start_key);
    $stmt->execute();
    $result = $stmt->get_result();
    $custom_start = $result->fetch_assoc();
    
    if ($custom_start) {
        return date('H:i:s', strtotime($custom_start['setting_value']));
    }
    
    // Fallback to weekly_schedule
    $query = "SELECT time_slot, shift_type, work_type 
              FROM weekly_schedule 
              WHERE user_id = ? 
              AND month = ? 
              AND year = ? 
              AND date_number = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isii", $user_id, $month, $year, $day);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedule = $result->fetch_assoc();
    
    if ($schedule && $schedule['work_type'] == 'Onsite') {
        $time_slot = $schedule['time_slot'];
        $start_time = explode(' - ', $time_slot)[0];
        return date('H:i:s', strtotime($start_time));
    }
    
    return '08:00:00';
}

// Function to check if user is late based on schedule
function isLateBasedOnSchedule($conn, $user_id, $time_in = null) {
    if ($time_in === null) {
        $time_in = date('H:i:s');
    }
    
    $schedule_start = getTodayScheduleStartTime($conn, $user_id);
    return $time_in > $schedule_start;
}

// Function to get late minutes based on schedule
function getLateMinutesBasedOnSchedule($conn, $user_id, $time_in = null) {
    if ($time_in === null) {
        $time_in = date('H:i:s');
    }
    
    $schedule_start = getTodayScheduleStartTime($conn, $user_id);
    
    if ($time_in > $schedule_start) {
        $time_ts = strtotime($time_in);
        $start_ts = strtotime($schedule_start);
        return round(($time_ts - $start_ts) / 60);
    }
    return 0;
}

// Function to format hours for display
function formatHours($hours) {
    $hours_int = floor($hours);
    $minutes = round(($hours - $hours_int) * 60);
    return "{$hours_int}h {$minutes}m";
}

// Function to verify and fix session if needed
function verifySession() {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    // Check if this is an advisor session
    if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] === 'admin' || $_SESSION['user_type'] === 'advisor')) {
        // Make sure we have advisor-specific data
        if (!isset($_SESSION['is_advisor'])) {
            $_SESSION['is_advisor'] = true;
        }
    }
    
    return true;
}
?>