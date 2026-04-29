<?php
require_once 'config.php';

echo "<h2>Database Connection Test</h2>";

// Test advisors
$result = mysqli_query($conn, "SELECT * FROM advisors");
echo "<h3>Advisors:</h3>";
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No advisors found. ";
    echo "Inserting sample data...<br>";
    
    // Insert sample data if empty
    mysqli_query($conn, "INSERT INTO advisors (full_name, title) VALUES 
        ('JM L Dominguiano', 'Sir'),
        ('Carlo M Bautista', 'Sir'),
        ('James Lorenz Feraer Lesanque', 'Sir')");
    echo "Sample advisors inserted!";
}

// Test positions
$result = mysqli_query($conn, "SELECT * FROM positions");
echo "<h3>Positions:</h3>";
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No positions found. Inserting sample data...<br>";
    mysqli_query($conn, "INSERT INTO positions (position_name) VALUES 
        ('Graphic Designer'),
        ('Developer'),
        ('Analyst')");
    echo "Sample positions inserted!";
}

// Test schools
$result = mysqli_query($conn, "SELECT * FROM schools");
echo "<h3>Schools:</h3>";
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No schools found. Inserting sample data...<br>";
    mysqli_query($conn, "INSERT INTO schools (school_name) VALUES 
        ('Kolehiyo ng Lungsod ng Dasmarinas'),
        ('NCST'),
        ('De La Salle University - Dasmarinas')");
    echo "Sample schools inserted!";
}
?>