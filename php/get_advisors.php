<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check connection
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$query = "SELECT id, full_name, title FROM advisors WHERE is_active = 1 OR is_active IS NULL ORDER BY full_name";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['success' => false, 'message' => 'Query failed: ' . mysqli_error($conn)]);
    exit;
}

$advisors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $advisors[] = $row;
}

echo json_encode(['success' => true, 'data' => $advisors]);
?>