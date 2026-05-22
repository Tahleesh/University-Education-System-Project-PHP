<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$Crs_ID = isset($_GET['Crs_ID']) ? intval($_GET['Crs_ID']) : 1;

if ($Crs_ID <= 0) {
    die("Invalid course ID");
}

$course_result = $conn->query("SELECT Name FROM COURSE WHERE Crs_ID = $Crs_ID");
$course = $course_result->fetch_assoc();
$course_name = $course['Name'] ?? "Course Exercises";
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course_name); ?> - Exercises</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/manage.css">
    <link rel="stylesheet" href="css/style.css">
    
</head>

<body>

<div class="container mt-3">
    <!-- Breadcrumb -->
    <div class="breadcrumb-box">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="../mainPages/mainPages.php" class="text-white">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="courses.php" class="text-white">Courses</a>
            </li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($course_name); ?> - Exercises</li>
        </ol>
    </div>

    <h2 class="header-title text-center mb-5">📝 Course Exercises</h2>
    
    <!-- Exercise Types -->
    <div class="row justify-content-center">
        <div class="col-md-5 mb-4">
            <div class="type-card midterm-card">
                <div class="type-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="type-name">Midterm Exercises</div>
                <div class="type-desc">
                    Practice exercises for midterm exam preparation
                </div>
                <a href="midterm-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="type-btn">
                    Open Midterm
                </a>
            </div>
        </div>
        
        <div class="col-md-5 mb-4">
            <div class="type-card final-card">
                <div class="type-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="type-name">Final Exercises</div>
                <div class="type-desc">
                    Comprehensive exercises for final exam preparation
                </div>
                <a href="final-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="type-btn">
                    Open Final
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>