<?php
include 'config.php';
header('Content-Type: text/html');

echo "<h2>System Settings Test</h2>";

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'system_settings'");
if ($table_check->num_rows == 0) {
    echo "<p style='color:red'>❌ system_settings table does not exist! Creating it...</p>";
    $create = "CREATE TABLE system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        description VARCHAR(255),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->query($create);
    echo "<p style='color:green'>✅ system_settings table created!</p>";
}

// Show current settings
echo "<h3>Current Schedule Settings:</h3>";
$result = $conn->query("SELECT * FROM system_settings WHERE setting_key LIKE 'schedule_%' ORDER BY setting_key");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Setting Key</th><th>Value</th><th>Description</th><th>Updated</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['setting_key'] . "</td>";
    echo "<td>" . $row['setting_value'] . "</td>";
    echo "<td>" . $row['description'] . "</td>";
    echo "<td>" . $row['updated_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Show session info (but don't modify it)
echo "<h3>Current Session:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<p>Session ID: " . session_id() . "</p>";
?>