<?php
$conn = mysqli_connect("localhost", "root", "", "imran_714_db");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // File upload handling
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $photo_name = basename($_FILES["photo"]["name"]);
    $target_file = $target_dir . uniqid() . "_" . $photo_name;
    
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        // Insert into database
        $sql = "INSERT INTO students (
            first_name, last_name, email, phone, department, 
            group_name, class_roll, board_roll, registration_no, photo
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssssss", 
            $_POST['first_name'],
            $_POST['last_name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['department'],
            $_POST['group'],
            $_POST['class_roll'],
            $_POST['board_roll'],
            $_POST['registration_no'],
            $target_file
        );
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: congratulations.php");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "File upload failed";
    }
}
?>