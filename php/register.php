<?php
require_once 'config.php';

// Important: Set header first
header('Content-Type: application/json');

// Allow cross-origin requests if needed (for development)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Check if it's POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false, 
        'message' => 'Method not allowed. Expected POST, got ' . $_SERVER['REQUEST_METHOD']
    ]);
    exit;
}

// Get and sanitize POST data
$full_name = isset($_POST['full_name']) ? mysqli_real_escape_string($conn, $_POST['full_name']) : '';
$username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$advisor = isset($_POST['advisor']) ? mysqli_real_escape_string($conn, $_POST['advisor']) : '';
$position = isset($_POST['position']) ? mysqli_real_escape_string($conn, $_POST['position']) : '';
$school = isset($_POST['school']) ? mysqli_real_escape_string($conn, $_POST['school']) : '';

// Validate inputs
if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
    echo json_encode([
        'success' => false, 
        'message' => 'All fields are required',
        'received' => $_POST
    ]);
    exit;
}

// Check if email already exists
$check_query = "SELECT id FROM users WHERE email = '$email' OR username = '$username'";
$check_result = mysqli_query($conn, $check_query);

if (!$check_result) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . mysqli_error($conn)
    ]);
    exit;
}

if (mysqli_num_rows($check_result) > 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Email or username already exists'
    ]);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$insert_query = "INSERT INTO users (full_name, username, email, password, advisor, position, school) 
                 VALUES ('$full_name', '$username', '$email', '$hashed_password', '$advisor', '$position', '$school')";

if (mysqli_query($conn, $insert_query)) {
    $user_id = mysqli_insert_id($conn);
    
    // Set session
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['email'] = $email;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Registration successful',
        'user_id' => $user_id
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Registration failed: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>