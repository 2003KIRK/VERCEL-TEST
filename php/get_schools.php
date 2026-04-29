<?php
require_once 'config.php';

header('Content-Type: application/json');

$query = "SELECT id, school_name, abbreviation FROM schools WHERE is_active = 1 ORDER BY school_name";
$result = mysqli_query($conn, $query);

$schools = [];
while ($row = mysqli_fetch_assoc($result)) {
    $schools[] = $row;
}

echo json_encode(['success' => true, 'data' => $schools]);
?>