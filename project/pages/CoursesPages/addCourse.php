<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['Role']) || ($_SESSION['Role'] != 'admin' && $_SESSION['Role'] != 'owner')) {
    header("Location: ../login.php");
    exit();
}

$message = '';
$Stud_ID = $_SESSION['student_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    // نعمل escape لنتجنب الأخطاء والكراشات
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);

    if (!empty($name)) {

        $sql = "INSERT INTO COURSE (Name, Description, Added_By)
                VALUES ('$name', '$description', $Stud_ID)";

        if ($conn->query($sql)) {

            $message = '<div class="alert alert-success">
                          <i class="bi bi-check-circle"></i> Course added successfully!
                        </div>';

            echo '<script>
                    setTimeout(function() {
                        window.location.href = "courses.php";
                    }, 1500);
                  </script>';

        } else {
            $message = '<div class="alert alert-danger">
                          <i class="bi bi-exclamation-triangle"></i> Error: ' . htmlspecialchars($conn->error) . '
                        </div>';
        }

    } else {
        $message = '<div class="alert alert-warning">
                      <i class="bi bi-exclamation-circle"></i> Course name is required!
                    </div>';
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 700px;
            margin: auto;
        }
        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
        }
    </style>
</head>
<body>
    <a href="courses.php" class="btn btn-outline-light back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4 text-primary">
                <i class="bi bi-plus-circle me-2"></i> Add New Course
            </h2>
            
            <?php echo $message; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="name" class="form-label fw-bold">
                        <i class="bi bi-book me-1"></i> Course Name *
                    </label>
                    <input type="text" class="form-control form-control-lg" id="name" name="name" 
                           placeholder="Enter course name" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">
                        <i class="bi bi-text-paragraph me-1"></i> Description
                    </label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="4" placeholder="Course description"></textarea>
                </div>
                
                <div class="d-grid gap-3 mt-4">
                    <button type="submit" class="btn btn-success btn-lg fw-bold py-3">
                        <i class="bi bi-check-circle me-2"></i> Add Course
                    </button>
                    
                    <a href="courses.php" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-x-circle me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('name').focus();
        });
    </script>
</body>
</html>