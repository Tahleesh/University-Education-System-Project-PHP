<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$role = $_SESSION['Role'] ?? "";
$Stud_ID = $_SESSION['student_id'] ?? 0;
$Crs_ID = isset($_GET['Crs_ID']) ? intval($_GET['Crs_ID']) : 0;

if ($Crs_ID <= 0) {
    die("Invalid course ID");
}

// جلب اسم الكورس
$course_result = $conn->query("SELECT Name FROM COURSE WHERE Crs_ID = $Crs_ID");
$course = $course_result->fetch_assoc();
$course_name = $course['Name'] ?? "Course";

// جلب تمارين الفاينل
$result = $conn->query("SELECT Tr_ID, Time FROM TRAINING WHERE Crs_ID = $Crs_ID AND Type = 'Final' ORDER BY Tr_ID ASC");
$trainings = [];
while($row = $result->fetch_assoc()){
    $trainings[] = $row;
}

// جلب عدد الأسئلة لكل تمرين
foreach ($trainings as &$training) {
    $count_result = $conn->query("SELECT COUNT(*) as question_count FROM QUESTION WHERE Tr_ID = " . $training['Tr_ID']);
    $data = $count_result->fetch_assoc();
    $training['question_count'] = $data['question_count'];
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Exercises - <?php echo htmlspecialchars($course_name); ?></title>
   
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/ExercisesStyle.css">

<body>

<div class="container mt-3">
    <!-- Back Button -->
    <a href="manage-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Exercises
    </a>
    
    <!-- Breadcrumb -->
    <div class="breadcrumb-box">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="../mainPages/mainPages.php" class="text-white">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="courses.php" class="text-white">Courses</a>
            </li>
            <li class="breadcrumb-item">
                <a href="manage-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="text-white"><?php echo htmlspecialchars($course_name); ?> Exercises</a>
            </li>
            <li class="breadcrumb-item active">Final Exercises</li>
        </ol>
    </div>
    
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-journal-text"></i> Final Exercises
            </h2>
            <p class="text-muted mb-0 mt-2">Comprehensive exercises for final exam preparation</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="exercise-count">
                <?= count($trainings) ?> Exercise<?= count($trainings) != 1 ? 's' : '' ?>
            </span>
            <?php if ($role == "admin" || $role == "owner"): ?>
                <a href="add-exercise.php?Crs_ID=<?= $Crs_ID ?>&type=Final" class="add-btn">
                    <i class="bi bi-plus-circle"></i> Add New Exercise
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Exercises List -->
    <?php if (empty($trainings)): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-journal-text"></i>
            </div>
            <h3 class="empty-title">No Final Exercises Available</h3>
            <p class="empty-text">
                <?php if ($role == "admin" || $role == "owner"): ?>
                    Click the "Add New Exercise" button to create the first final exercise.
                <?php else: ?>
                    Please check back later or contact your instructor.
                <?php endif; ?>
            </p>
        </div>
    <?php else: ?>
        <?php foreach ($trainings as $index => $training): ?>
            <div class="exercise-card">
                <div class="exercise-number">
                    <i class="bi bi-list-ol"></i>
                    Final Exercise <?= $index + 1 ?>
                </div>
                
                <div class="exercise-details">
                    <div class="detail-box">
                        <div class="detail-value"><?= $training['question_count'] ?></div>
                        <div class="detail-label">Questions</div>
                    </div>
                    
                    <div class="detail-box">
                        <div class="detail-value"><?= $training['Time'] ?></div>
                        <div class="detail-label">Minutes</div>
                    </div>
                </div>
                
                <div class="exercise-actions">
                    <!-- Start Exercise -->
                    <a href="start-exam.php?Tr_ID=<?= $training['Tr_ID'] ?>&Crs_ID=<?= $Crs_ID ?>"
                       class="action-btn btn-start">
                        <i class="bi bi-play-fill"></i> Start Exercise
                    </a>

                    <?php if ($role == "admin" || $role == "owner"): ?>
                        <!-- Manage Questions -->
                        <a href="manage-questions.php?Tr_ID=<?= $training['Tr_ID'] ?>&Crs_ID=<?= $Crs_ID ?>" 
                           class="action-btn btn-edit">
                            <i class="bi bi-pencil"></i> Manage Questions
                        </a>

                        <!-- Delete Exercise -->
                        <a href="delete-exercise.php?training_id=<?= $training['Tr_ID'] ?>&course_id=<?= $Crs_ID ?>" 
                           class="action-btn btn-delete"
                           onclick="return confirm('Are you sure you want to delete this exercise? All questions will be deleted.');">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>