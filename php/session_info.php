<?php
include 'config.php';
header('Content-Type: text/html');

echo "<h2>Session Information</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . session_status() . "</p>";
echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Cookies:</h3>";
echo "<pre>";
print_r($_COOKIE);
echo "</pre>";

// Check if user is in advisors
if (isset($_SESSION['user_id'])) {
    $query = "SELECT id, full_name, role FROM advisors WHERE id = " . $_SESSION['user_id'];
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        echo "<h3 style='color:green'>✅ User is an ADVISOR/ADMIN</h3>";
        $advisor = $result->fetch_assoc();
        echo "<pre>";
        print_r($advisor);
        echo "</pre>";
    } else {
        echo "<h3 style='color:blue'>User is a STUDENT</h3>";
    }
}
?>