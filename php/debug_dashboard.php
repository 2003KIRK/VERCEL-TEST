<?php
require_once 'config.php';

echo "<h2>Dashboard Data Debug</h2>";

// Check session
echo "<h3>1. Session Data:</h3>";
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color:red'>❌ No user_id in session!</p>";
    echo "<p>Session ID: " . session_id() . "</p>";
    exit;
}

$user_id = $_SESSION['user_id'];
echo "<p>✅ User ID: $user_id</p>";

// Check users table
echo "<h3>2. User Data:</h3>";
$user_query = "SELECT id, full_name, username, email FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);

if (!$user_result) {
    echo "<p style='color:red'>❌ Query failed: " . mysqli_error($conn) . "</p>";
} else if (mysqli_num_rows($user_result) == 0) {
    echo "<p style='color:red'>❌ No user found with ID: $user_id</p>";
} else {
    $user = mysqli_fetch_assoc($user_result);
    echo "<pre>";
    print_r($user);
    echo "</pre>";
}

// Check quick_actions table
echo "<h3>3. Quick Actions Table:</h3>";
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'quick_actions'");
if (mysqli_num_rows($check_table) == 0) {
    echo "<p style='color:orange'>⚠️ quick_actions table doesn't exist. Creating it...</p>";
    
    // Create the table
    $create = "CREATE TABLE IF NOT EXISTS quick_actions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action_name VARCHAR(100) NOT NULL,
        is_completed BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    
    if (mysqli_query($conn, $create)) {
        echo "<p style='color:green'>✅ quick_actions table created!</p>";
        
        // Insert sample data
        $insert = "INSERT INTO quick_actions (user_id, action_name, is_completed) 
                   SELECT $user_id, 'Required Hours', 0
                   UNION ALL
                   SELECT $user_id, 'Required Hours', 1";
        mysqli_query($conn, $insert);
    } else {
        echo "<p style='color:red'>❌ Failed to create table: " . mysqli_error($conn) . "</p>";
    }
}

// Check recent_records table
echo "<h3>4. Recent Records Table:</h3>";
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'recent_records'");
if (mysqli_num_rows($check_table) == 0) {
    echo "<p style='color:orange'>⚠️ recent_records table doesn't exist. Creating it...</p>";
    
    $create = "CREATE TABLE IF NOT EXISTS recent_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        date VARCHAR(20),
        record_type VARCHAR(50),
        status VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    
    if (mysqli_query($conn, $create)) {
        echo "<p style='color:green'>✅ recent_records table created!</p>";
        
        // Insert sample data
        $insert = "INSERT INTO recent_records (user_id, date, record_type, status) 
                   VALUES ($user_id, '02/05/26', 'Attendance', 'Present')";
        mysqli_query($conn, $insert);
    } else {
        echo "<p style='color:red'>❌ Failed to create table: " . mysqli_error($conn) . "</p>";
    }
}

// Try to fetch the JSON data
echo "<h3>5. Testing get_dashboard_data.php:</h3>";
$dashboard_data = file_get_contents('http://localhost/TESDA-ATTENDANCE/php/get_dashboard_data.php');
echo "<pre>";
print_r(json_decode($dashboard_data, true));
echo "</pre>";
?>