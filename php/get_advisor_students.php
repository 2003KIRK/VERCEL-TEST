<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$advisor_id = $_SESSION['user_id'];

// First verify this user is an advisor
$advisor_check = "SELECT id, full_name FROM advisors WHERE id = ?";
$stmt = $conn->prepare($advisor_check);
$stmt->bind_param("i", $advisor_id);
$stmt->execute();
$advisor_result = $stmt->get_result();
$advisor = $advisor_result->fetch_assoc();

if (!$advisor) {
    echo json_encode(['success' => false, 'message' => 'Advisor not found']);
    exit;
}

$advisor_name = $advisor['full_name'];

// Get students assigned to this advisor (using advisor name from users table)
$query = "SELECT u.id, u.full_name, u.school, u.position, 
                 COALESCE(u.required_hours, 500) as required_hours,
                 COALESCE(SUM(al.total_hours_rendered), 0) as completed_hours
          FROM users u
          LEFT JOIN attendance_logs al ON u.id = al.user_id
          WHERE u.advisor = ?
          GROUP BY u.id
          ORDER BY u.full_name";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $advisor_name);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = [
        'id' => $row['id'],
        'full_name' => $row['full_name'],
        'school' => $row['school'] ?? 'Not set',
        'position' => $row['position'] ?? 'Not set',
        'required_hours' => $row['required_hours'],
        'completed_hours' => round($row['completed_hours'], 2),
        'remaining_hours' => max(0, $row['required_hours'] - $row['completed_hours'])
    ];
}

echo json_encode(['success' => true, 'students' => $students]);
?>