<?php
require_once 'config.php';
header('Content-Type: application/json');

// Enable error reporting for debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
// Get month and year from URL parameters (default to CURRENT month/year)
$month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$month_name = date('F', mktime(0, 0, 0, $month, 1, $year));

try {
    // Get user data from users table
    $user_query = "SELECT full_name, advisor, position, school FROM users WHERE id = ?";
    $stmt = $conn->prepare($user_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    
    if (!$user_data) {
        throw new Exception('User not found');
    }
    
    // Get advisor details
    $advisor_name = $user_data['advisor'] ?? '';
    $advisor_data = null;
    $advisor_id = null;
    
    if (!empty($advisor_name)) {
        // Try exact match first
        $advisor_query = "SELECT id, full_name, title, email, department FROM advisors WHERE full_name = ?";
        $stmt = $conn->prepare($advisor_query);
        $stmt->bind_param("s", $advisor_name);
        $stmt->execute();
        $advisor_result = $stmt->get_result();
        $advisor_data = $advisor_result->fetch_assoc();
        
        // If no exact match, try without "Sir" prefix
        if (!$advisor_data && strpos($advisor_name, 'Sir ') === 0) {
            $name_without_sir = substr($advisor_name, 4);
            $advisor_query = "SELECT id, full_name, title, email, department FROM advisors WHERE full_name = ?";
            $stmt = $conn->prepare($advisor_query);
            $stmt->bind_param("s", $name_without_sir);
            $stmt->execute();
            $advisor_result = $stmt->get_result();
            $advisor_data = $advisor_result->fetch_assoc();
        }
        
        if ($advisor_data) {
            $advisor_id = $advisor_data['id'];
        }
    }
    
    // Get or create user assignment
    $assignment_query = "SELECT * FROM user_assignments WHERE user_id = ?";
    $stmt = $conn->prepare($assignment_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $assignment_result = $stmt->get_result();
    $assignment = $assignment_result->fetch_assoc();
    
    // If no assignment exists, create one
    if (!$assignment) {
        $work_days = 'Monday-Saturday';
        $assigned_company = $advisor_data['department'] ?? 'DLSU-D TESDA Center';
        $position = $user_data['position'] ?? 'OJT Trainee';
        $supervisor_id = $advisor_data['id'] ?? null;
        
        $insert_query = "INSERT INTO user_assignments (user_id, work_days, assigned_company, position, supervisor_id) 
                         VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("isssi", $user_id, $work_days, $assigned_company, $position, $supervisor_id);
        $stmt->execute();
        
        // Fetch the new assignment
        $stmt = $conn->prepare($assignment_query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $assignment_result = $stmt->get_result();
        $assignment = $assignment_result->fetch_assoc();
    }
    
    // Get supervisor name
    $supervisor_name = 'Not Assigned';
    if (!empty($assignment['supervisor_id'])) {
        $sup_query = "SELECT full_name, title FROM advisors WHERE id = ?";
        $stmt = $conn->prepare($sup_query);
        $stmt->bind_param("i", $assignment['supervisor_id']);
        $stmt->execute();
        $sup_result = $stmt->get_result();
        $sup_data = $sup_result->fetch_assoc();
        if ($sup_data) {
            $supervisor_name = trim(($sup_data['title'] ?? '') . ' ' . ($sup_data['full_name'] ?? ''));
        }
    }
    
    // ============================================
    // GET CUSTOM SCHEDULE TIMES FROM SYSTEM_SETTINGS
    // ============================================
    $custom_schedule_times = [];
    
    // Get start times for each month
    $start_query = "SELECT setting_key, setting_value FROM system_settings 
                    WHERE setting_key LIKE 'schedule_start_time_month_%'";
    $start_result = $conn->query($start_query);
    while ($row = $start_result->fetch_assoc()) {
        if (preg_match('/schedule_start_time_month_(\d+)/', $row['setting_key'], $matches)) {
            $month_num = intval($matches[1]);
            $start_time = $row['setting_value'];
            
            // Get end time for same month
            $end_key = "schedule_end_time_month_" . $month_num;
            $end_query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
            $end_stmt = $conn->prepare($end_query);
            $end_stmt->bind_param("s", $end_key);
            $end_stmt->execute();
            $end_result = $end_stmt->get_result();
            $end_row = $end_result->fetch_assoc();
            $end_time = $end_row ? $end_row['setting_value'] : '17:00';
            
            // Format time for display
            $start_display = date('g:i A', strtotime($start_time));
            $end_display = date('g:i A', strtotime($end_time));
            $custom_schedule_times[$month_num] = $start_display . ' - ' . $end_display;
        }
    }
    
    // ============================================
    // AUTO-GENERATE SCHEDULE FOR THIS MONTH/YEAR
    // ============================================
    
    // Check if schedule exists for this month/year
    $schedule_query = "SELECT * FROM weekly_schedule 
                       WHERE user_id = ? AND month = ? AND year = ? 
                       ORDER BY date_number";
    $stmt = $conn->prepare($schedule_query);
    $stmt->bind_param("isi", $user_id, $month_name, $year);
    $stmt->execute();
    $schedule_result = $stmt->get_result();
    
    $weekly_schedule = [];
    if ($schedule_result->num_rows > 0) {
        // Schedule exists - use it
        while ($row = $schedule_result->fetch_assoc()) {
            $weekly_schedule[] = $row;
        }
    } else {
        // NO SCHEDULE EXISTS - AUTO-GENERATE IT using advisor-specific pattern!
        $weekly_schedule = generateScheduleWithAdvisorPattern($user_id, $advisor_id, $month, $year, $conn);
        
        // Save the generated schedule to database
        if (!empty($weekly_schedule)) {
            saveScheduleToDatabase($user_id, $weekly_schedule, $month_name, $year, $conn);
        }
    }
    
    // ============================================
    // AUTO-GENERATE CALENDAR DAYS
    // ============================================
    
    // Check if calendar days exist for this month/year
    $calendar_query = "SELECT * FROM calendar_days 
                       WHERE user_id = ? AND month = ? AND year = ?";
    $stmt = $conn->prepare($calendar_query);
    $stmt->bind_param("isi", $user_id, $month_name, $year);
    $stmt->execute();
    $calendar_result = $stmt->get_result();
    
    $calendar_days = [];
    if ($calendar_result->num_rows > 0) {
        // Calendar exists - use it
        while ($row = $calendar_result->fetch_assoc()) {
            $calendar_days[$row['day_number']] = $row;
        }
    } else {
        // NO CALENDAR DAYS - AUTO-GENERATE THEM!
        $calendar_days = generateCalendarDaysFromSchedule($weekly_schedule, $month, $year);
        
        // Save the generated calendar days
        if (!empty($calendar_days)) {
            saveCalendarDaysToDatabase($user_id, $calendar_days, $month_name, $year, $conn);
        }
    }
    
    // Prepare response
    $response = [
        'success' => true,
        'user_data' => [
            'full_name' => $user_data['full_name'],
            'advisor' => $user_data['advisor'],
            'position' => $user_data['position'],
            'school' => $user_data['school']
        ],
        'assignment' => [
            'work_days' => $assignment['work_days'] ?? 'Monday-Saturday',
            'assigned_company' => $assignment['assigned_company'] ?? 'DLSU-D TESDA Center',
            'position' => $assignment['position'] ?? $user_data['position'] ?? 'OJT Trainee',
            'supervisor_name' => $supervisor_name,
            'supervisor_id' => $assignment['supervisor_id'] ?? null
        ],
        'weekly_schedule' => $weekly_schedule,
        'calendar_days' => $calendar_days,
        'custom_schedule_times' => $custom_schedule_times
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

// ============================================
// NEW FUNCTIONS FOR ADVISOR-SPECIFIC PATTERNS
// ============================================

/**
 * Get advisor's schedule pattern from database
 */
function getAdvisorSchedulePattern($conn, $advisor_id) {
    $pattern = [];
    
    if (!$advisor_id) {
        return getDefaultSchedulePattern();
    }
    
    $query = "SELECT week_number, day_of_week, work_type 
              FROM advisor_schedule_patterns 
              WHERE advisor_id = ? 
              ORDER BY week_number, day_of_week";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $advisor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $pattern[$row['week_number']][$row['day_of_week']] = $row['work_type'];
    }
    
    // If no pattern found, use default
    if (empty($pattern)) {
        return getDefaultSchedulePattern();
    }
    
    return $pattern;
}

/**
 * Get default schedule pattern (fallback)
 */
function getDefaultSchedulePattern() {
    return [
        1 => [1 => 'Onsite', 2 => 'Onsite', 3 => 'Onsite', 4 => 'Rest', 5 => 'WFH', 6 => 'WFH'],
        2 => [1 => 'WFH', 2 => 'Onsite', 3 => 'Onsite', 4 => 'Onsite', 5 => 'Rest', 6 => 'WFH'],
        3 => [1 => 'WFH', 2 => 'WFH', 3 => 'Onsite', 4 => 'Onsite', 5 => 'Onsite', 6 => 'Rest'],
        4 => [1 => 'Rest', 2 => 'WFH', 3 => 'WFH', 4 => 'Onsite', 5 => 'Onsite', 6 => 'Onsite']
    ];
}

/**
 * Get time slot with custom admin settings (changes every month)
 */
function getMonthTimeSlotWithCustom($month, $year, $conn) {
    // Check for custom time in system_settings
    $start_key = "schedule_start_time_month_" . $month;
    $end_key = "schedule_end_time_month_" . $month;
    
    $query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $start_key);
    $stmt->execute();
    $start_result = $stmt->get_result();
    $start_row = $start_result->fetch_assoc();
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $end_key);
    $stmt->execute();
    $end_result = $stmt->get_result();
    $end_row = $end_result->fetch_assoc();
    
    if ($start_row && $end_row) {
        $start_display = date('g:i A', strtotime($start_row['setting_value']));
        $end_display = date('g:i A', strtotime($end_row['setting_value']));
        return $start_display . ' - ' . $end_display;
    }
    
    // Default 3-month cycle (changes every month)
    $monthIndex = $month % 3;
    switch($monthIndex) {
        case 1: // Months like April, July, October, January
            return '7:00 AM - 4:00 PM';
        case 2: // Months like May, August, November, February
            return '9:00 AM - 6:00 PM';
        default: // Months like March, June, September, December
            return '8:00 AM - 5:00 PM';
    }
}

/**
 * Generate schedule using advisor's pattern (changes every month)
 */
function generateScheduleWithAdvisorPattern($user_id, $advisor_id, $month, $year, $conn) {
    // Get advisor's pattern
    $pattern = getAdvisorSchedulePattern($conn, $advisor_id);
    
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $schedule = [];
    $dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    
    // Get time slot for this month (changes every month)
    $monthTimeSlot = getMonthTimeSlotWithCustom($month, $year, $conn);
    
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = new DateTime("$year-$month-$day");
        $dayOfWeek = $date->format('N'); // 1 (Monday) to 7 (Sunday)
        
        // Skip Sundays (day 7)
        if ($dayOfWeek == 7) {
            continue;
        }
        
        // Calculate week of month (1-4, cycling)
        $weekOfMonth = ceil($day / 7);
        if ($weekOfMonth > 4) {
            $weekOfMonth = (($weekOfMonth - 1) % 4) + 1;
        }
        
        // Get work type from advisor's pattern
        $workType = $pattern[$weekOfMonth][$dayOfWeek] ?? 'Onsite';
        
        // Set time slot based on work type
        if ($workType == 'Onsite') {
            $timeSlot = $monthTimeSlot;
        } elseif ($workType == 'WFH') {
            $timeSlot = 'Flexible (Work From Home)';
        } elseif ($workType == 'Rest') {
            $timeSlot = 'Day Off';
        } else {
            $timeSlot = 'Flexible';
        }
        
        $schedule[] = [
            'user_id' => $user_id,
            'day_of_week' => $dayNames[$dayOfWeek - 1],
            'date_number' => $day,
            'time_slot' => $timeSlot,
            'shift_type' => $workType,
            'work_type' => $workType,
            'status' => ($workType == 'Rest') ? 'Day Off' : 'Scheduled'
        ];
    }
    
    return $schedule;
}

/**
 * Save generated schedule to database
 */
function saveScheduleToDatabase($user_id, $schedule, $month_name, $year, $conn) {
    // Delete existing schedule for this month/year
    $delete_query = "DELETE FROM weekly_schedule WHERE user_id = ? AND month = ? AND year = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("isi", $user_id, $month_name, $year);
    $stmt->execute();
    
    // Insert new schedule
    $insert_query = "INSERT INTO weekly_schedule 
                     (user_id, day_of_week, date_number, month, year, time_slot, shift_type, work_type, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($insert_query);
    
    foreach ($schedule as $item) {
        $time_slot = $item['time_slot'] ?? '8:00 AM - 5:00 PM';
        
        $stmt->bind_param(
            "isississs", 
            $user_id,
            $item['day_of_week'],
            $item['date_number'],
            $month_name,
            $year,
            $time_slot,
            $item['shift_type'],
            $item['work_type'],
            $item['status']
        );
        $stmt->execute();
    }
    
    error_log("Saved " . count($schedule) . " schedule entries for $month_name $year");
}

/**
 * Generate calendar days from schedule
 */
function generateCalendarDaysFromSchedule($schedule, $month, $year) {
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $calendarDays = [];
    
    // Create lookup array from schedule
    $scheduleLookup = [];
    foreach ($schedule as $item) {
        $scheduleLookup[$item['date_number']] = $item;
    }
    
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = new DateTime("$year-$month-$day");
        $dayOfWeek = $date->format('N');
        
        if (isset($scheduleLookup[$day])) {
            $workType = $scheduleLookup[$day]['work_type'];
            $hasActivity = ($workType != 'Rest' && $workType != 'Weekend');
            $isWorkDay = ($workType == 'Onsite' || $workType == 'WFH');
        } else {
            // Sunday or unscheduled day
            $workType = ($dayOfWeek == 7) ? 'Weekend' : 'Available';
            $hasActivity = 0;
            $isWorkDay = 0;
        }
        
        $calendarDays[$day] = [
            'day_number' => $day,
            'has_activity' => $hasActivity ? 1 : 0,
            'is_work_day' => $isWorkDay ? 1 : 0,
            'work_type' => $workType
        ];
    }
    
    return $calendarDays;
}

/**
 * Save calendar days to database
 */
function saveCalendarDaysToDatabase($user_id, $calendarDays, $month_name, $year, $conn) {
    // Delete existing calendar days for this month/year
    $delete_query = "DELETE FROM calendar_days WHERE user_id = ? AND month = ? AND year = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("isi", $user_id, $month_name, $year);
    $stmt->execute();
    
    // Insert new calendar days
    $insert_query = "INSERT INTO calendar_days 
                     (user_id, month, year, day_number, has_activity, is_work_day, work_type) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($insert_query);
    
    foreach ($calendarDays as $day => $data) {
        $work_type = $data['work_type'] ?? 'Onsite';
        $stmt->bind_param(
            "isiiiss",
            $user_id,
            $month_name,
            $year,
            $day,
            $data['has_activity'],
            $data['is_work_day'],
            $work_type
        );
        $stmt->execute();
    }
}
?>