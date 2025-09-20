<?php
$conn = mysqli_connect("localhost", "root", "", "imran_714_db");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$student = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle photo update if new file is uploaded
    if ($_FILES['photo']['size'] > 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $photo_name = basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . uniqid() . "_" . $photo_name;
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            // Delete old photo file
            if (file_exists($student['photo'])) {
                unlink($student['photo']);
            }
            $photo_path = $target_file;
        } else {
            echo "File upload failed";
            exit;
        }
    } else {
        // Keep existing photo
        $photo_path = $student['photo'];
    }
    
    // Update database
    $sql = "UPDATE students SET
        first_name = ?,
        last_name = ?,
        email = ?,
        phone = ?,
        department = ?,
        group_name = ?,
        class_roll = ?,
        board_roll = ?,
        registration_no = ?,
        photo = ?
        WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssssssi", 
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['department'],
        $_POST['group'],
        $_POST['class_roll'],
        $_POST['board_roll'],
        $_POST['registration_no'],
        $photo_path,
        $id
    );
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: students.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #f8f9fa;
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .form-label {
            font-weight: 600;
            color: #34495e;
        }
        .photo-preview {
            max-width: 200px;
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
    <script>
        function previewPhoto(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('photo-preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="form-header">Edit Student Record</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="<?= $student['first_name'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="<?= $student['last_name'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= $student['email'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" pattern="[0-9]{11}" value="<?= $student['phone'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Department <span class="text-danger">*</span></label>
                            <select name="department" class="form-select" required>
                                <option value="CST" <?= $student['department'] == 'CST' ? 'selected' : '' ?>>CST</option>
                                <option value="EET" <?= $student['department'] == 'EET' ? 'selected' : '' ?>>EET</option>
                                <option value="TEXTILE" <?= $student['department'] == 'TEXTILE' ? 'selected' : '' ?>>TEXTILE</option>
                                <option value="CIVIL" <?= $student['department'] == 'CIVIL' ? 'selected' : '' ?>>CIVIL</option>
                                <option value="ARCHITECTURE" <?= $student['department'] == 'ARCHITECTURE' ? 'selected' : '' ?>>ARCHITECTURE</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Group <span class="text-danger">*</span></label>
                            <input type="text" name="group" class="form-control" value="<?= $student['group_name'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Class Roll <span class="text-danger">*</span></label>
                            <input type="text" name="class_roll" class="form-control" value="<?= $student['class_roll'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Board Roll <span class="text-danger">*</span></label>
                            <input type="text" name="board_roll" class="form-control" value="<?= $student['board_roll'] ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Registration No <span class="text-danger">*</span></label>
                            <input type="text" name="registration_no" class="form-control" value="<?= $student['registration_no'] ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Student Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*" onchange="previewPhoto(event)">
                            <div class="form-text">Leave blank to keep current photo</div>
                            
                            <div class="mt-3">
                                <label class="form-label">Current Photo:</label>
                                <img src="<?= $student['photo'] ?>" alt="Current Photo" class="photo-preview" id="photo-preview">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="students.php" class="btn btn-secondary me-md-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Record</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>