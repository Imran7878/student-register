<?php
$conn = mysqli_connect("localhost", "root", "", "imran_714_db");
if (!$conn) die("Connection failed: " . mysqli_connect_error());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Student Registration Form</h2>
        <form action="register.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department" class="form-select" required>
                    <option value="">Select Department</option>
                    <option value="CST">CST</option>
                    <option value="EET">EET</option>
                    <option value="TEXTILE">TEXTILE</option>
                    <option value="CIVIL">CIVIL</option>
                    <option value="ARCHITECTURE">ARCHITECTURE</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Group</label>
                <input type="text" name="group" class="form-control" required>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Class Roll</label>
                    <input type="text" name="class_roll" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Board Roll</label>
                    <input type="text" name="board_roll" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration No</label>
                    <input type="text" name="registration_no" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Student Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Submit Registration</button>
        </form>
    </div>
</body>
</html>