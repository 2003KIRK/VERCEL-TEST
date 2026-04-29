<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize POST data
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit;
}

// ==================== CHECK USERS TABLE (STUDENTS) ====================
$student_query = "SELECT id, full_name, username, email, password, position, school, advisor, 'student' as user_type FROM users WHERE email = '$email'";
$student_result = mysqli_query($conn, $student_query);

if (mysqli_num_rows($student_result) > 0) {
    $user = mysqli_fetch_assoc($student_result);
    
    if (password_verify($password, $user['password'])) {
        // Clear any existing session
        session_unset();
        
        // Set session for student
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = 'student';
        $_SESSION['advisor_id'] = $user['advisor'];
        $_SESSION['is_advisor'] = false;
        
        // Log the session
        error_log("Student logged in: " . $user['email'] . " - Session ID: " . session_id());
        
        echo json_encode([
            'success' => true, 
            'user_type' => 'student',
            'full_name' => $user['full_name'],
            'message' => 'Login successful',
            'redirect' => '../html/Homepage.html?username=' . urlencode($user['full_name'])
        ]);
        exit;
    }
}

// ==================== CHECK ADVISORS TABLE (ADMIN/ADVISOR) ====================
$advisor_query = "SELECT id, full_name, email, password, role, 'advisor' as user_type FROM advisors WHERE email = '$email'";
$advisor_result = mysqli_query($conn, $advisor_query);

if (mysqli_num_rows($advisor_result) > 0) {
    $advisor = mysqli_fetch_assoc($advisor_result);
    
    if (password_verify($password, $advisor['password'])) {
        // Clear any existing session
        session_unset();
        
        // Set session for admin/advisor
        $_SESSION['user_id'] = $advisor['id'];
        $_SESSION['full_name'] = $advisor['full_name'];
        $_SESSION['email'] = $advisor['email'];
        $_SESSION['user_type'] = $advisor['role']; // 'admin' or 'advisor'
        $_SESSION['is_admin'] = ($advisor['role'] == 'admin');
        $_SESSION['is_advisor'] = true;
        
        // Log the session
        error_log("Admin/Advisor logged in: " . $advisor['email'] . " - Role: " . $advisor['role'] . " - Session ID: " . session_id());
        
        // Both admin and advisor go to advisor_dashboard.html
        $redirect = '../html/advisor_dashboard.html';
        
        echo json_encode([
            'success' => true,
            'user_type' => $advisor['role'],
            'full_name' => $advisor['full_name'],
            'message' => 'Login successful',
            'redirect' => $redirect
        ]);
        exit;
    }
}

// ==================== NO USER FOUND ====================
echo json_encode(['success' => false, 'message' => 'Invalid email or password']);

mysqli_close($conn);
?>