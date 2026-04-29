<?php
// Save as: C:\xampp\htdocs\TESDA-ATTENDANCE\php\debug_login.php
require_once 'config.php';

echo "<h2>Login Debug Tool</h2>";

// Test 1: Check database connection
echo "<h3>1. Database Connection:</h3>";
if ($conn) {
    echo "✅ Connected successfully<br>";
} else {
    echo "❌ Connection failed: " . mysqli_connect_error() . "<br>";
}

// Test 2: Check if users table exists
echo "<h3>2. Users Table:</h3>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Users table exists<br>";
    
    // Show count of users
    $count = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
    $row = mysqli_fetch_assoc($count);
    echo "Total users in database: " . $row['total'] . "<br>";
    
    // Show first 5 users (passwords hidden)
    $users = mysqli_query($conn, "SELECT id, full_name, email, username, created_at FROM users LIMIT 5");
    echo "<h4>Sample users:</h4>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Created</th></tr>";
    while ($user = mysqli_fetch_assoc($users)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['full_name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Users table does not exist!<br>";
}

// Test 3: Check advisors table
echo "<h3>3. Advisors Table:</h3>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'advisors'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Advisors table exists<br>";
    $advisors = mysqli_query($conn, "SELECT * FROM advisors");
    echo "<ul>";
    while ($adv = mysqli_fetch_assoc($advisors)) {
        echo "<li>" . $adv['full_name'] . " (" . $adv['title'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Advisors table does not exist!<br>";
}

// Test 4: Check positions table
echo "<h3>4. Positions Table:</h3>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'positions'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Positions table exists<br>";
    $positions = mysqli_query($conn, "SELECT * FROM positions");
    echo "<ul>";
    while ($pos = mysqli_fetch_assoc($positions)) {
        echo "<li>" . $pos['position_name'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Positions table does not exist!<br>";
}

// Test 5: Check schools table
echo "<h3>5. Schools Table:</h3>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'schools'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Schools table exists<br>";
    $schools = mysqli_query($conn, "SELECT * FROM schools");
    echo "<ul>";
    while ($sch = mysqli_fetch_assoc($schools)) {
        echo "<li>" . $sch['school_name'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Schools table does not exist!<br>";
}

// Test 6: Test login with a sample (if you have a test user)
echo "<h3>6. Test Password Verification:</h3>";
$test_email = "admin@tesda.edu"; // Change this to an email you know exists
$test_password = "password"; // Change this to the actual password

$query = "SELECT * FROM users WHERE email = '$test_email'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "User found: " . $user['full_name'] . "<br>";
    if (password_verify($test_password, $user['password'])) {
        echo "✅ Password verification works!<br>";
    } else {
        echo "❌ Password verification failed<br>";
    }
} else {
    echo "Test user not found. Create one first.<br>";
}
?>