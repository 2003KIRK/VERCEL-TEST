<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../html/IDLE_home.html');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['requirement_file'])) {
    $target_dir = "../uploads/requirements/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES['requirement_file']['name']);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Allow certain file formats
    $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    
    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES['requirement_file']['tmp_name'], $target_file)) {
            $requirement_name = mysqli_real_escape_string($conn, $_POST['requirement_name']);
            $file_path = mysqli_real_escape_string($conn, $target_file);
            
            $query = "INSERT INTO user_requirements (user_id, requirement_name, file_path, file_type) 
                      VALUES ($user_id, '$requirement_name', '$file_path', '$file_type')";
            
            if (mysqli_query($conn, $query)) {
                echo json_encode(['success' => true, 'message' => 'File uploaded successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database error']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading file']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'File type not allowed']);
    }
}
?>