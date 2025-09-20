<?php
$conn = mysqli_connect("localhost", "root", "", "imran_714_db");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Student Details</h2>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <img src="<?= $row['photo'] ?>" alt="Student Photo" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>First Name:</strong> <?= $row['first_name'] ?></p>
                                <p><strong>Last Name:</strong> <?= $row['last_name'] ?></p>
                                <p><strong>Email:</strong> <?= $row['email'] ?></p>
                                <p><strong>Phone:</strong> <?= $row['phone'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Department:</strong> <?= $row['department'] ?></p>
                                <p><strong>Group:</strong> <?= $row['group_name'] ?></p>
                                <p><strong>Class Roll:</strong> <?= $row['class_roll'] ?></p>
                                <p><strong>Board Roll:</strong> <?= $row['board_roll'] ?></p>
                                <p><strong>Registration No:</strong> <?= $row['registration_no'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="students.php" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>