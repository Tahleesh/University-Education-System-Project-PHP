<?php
session_start();
require "../../config/config.php";


if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$role = $_SESSION['Role'] ?? "";
$Stud_ID = $_SESSION['student_id'];
$Crs_ID = $_GET['Crs_ID'] ?? 1;


$course_stmt = $conn->prepare("SELECT Name FROM COURSE WHERE Crs_ID = ?");
$course_stmt->bind_param("i", $Crs_ID);
$course_stmt->execute();
$course = $course_stmt->get_result()->fetch_assoc();
$course_name = $course['Name'] ?? "Course";
$course_stmt->close();


$stmt = $conn->prepare("
    SELECT Tr_ID, Time 
    FROM TRAINING 
    WHERE Crs_ID = ? AND Type = 'midterm'
    ORDER BY Tr_ID ASC
");
$stmt->bind_param("i", $Crs_ID);
$stmt->execute();
$trainings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();


foreach ($trainings as &$training) {
    $stmt = $conn->prepare("SELECT COUNT(*) as question_count FROM QUESTION WHERE Tr_ID = ?");
    $stmt->bind_param("i", $training['Tr_ID']);
    $stmt->execute();
    $training['question_count'] = $stmt->get_result()->fetch_assoc()['question_count'];
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm Exercises - <?= htmlspecialchars($course_name) ?></title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/ExercisesStyle.css">

</head>

<body>

<div class="container mt-3">

    <!-- Back Button -->
    <a href="manage-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Exercises
    </a>

    <!-- Breadcrumb -->
    <div class="breadcrumb-box">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="../mainPages/mainPages.php">Home</a></li>
            <li class="breadcrumb-item"><a href="courses.php">Courses</a></li>
            <li class="breadcrumb-item"><a href="manage-exercises.php?Crs_ID=<?= $Crs_ID ?>"><?= htmlspecialchars($course_name) ?> Exercises</a></li>
            <li class="breadcrumb-item active">Midterm Exercises</li>
        </ol>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="page-title"><i class="bi bi-file-earmark-text"></i> Midterm Exercises</h2>
            <p class="text-muted mb-0 mt-2">Practice exercises for midterm exam preparation</p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="exercise-count"><?= count($trainings) ?> Exercise<?= count($trainings) != 1 ? 's' : '' ?></span>

            <?php if ($role == "admin" || $role == "owner"): ?>
                <a href="add-exercise.php?Crs_ID=<?= $Crs_ID ?>&type=midterm" class="add-btn">
                    <i class="bi bi-plus-circle"></i> Add New Exercise
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Exercises -->
    <?php if (empty($trainings)): ?>

        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-file-earmark-text"></i></div>
            <h3 class="empty-title">No Midterm Exercises Available</h3>
            <p class="empty-text">
                <?php if ($role == "admin" || $role == "owner"): ?>
                    Click "Add New Exercise" to create one.
                <?php else: ?>
                    Please check back later.
                <?php endif; ?>
            </p>
        </div>

    <?php else: ?>
        <?php foreach ($trainings as $index => $training): ?>
            <div class="exercise-card">

                <div class="exercise-number">
                    <i class="bi bi-list-ol"></i>
                    Midterm Exercise <?= $index + 1 ?>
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

                    <!-- Start -->
                    <a href="start-exam.php?Tr_ID=<?= $training['Tr_ID'] ?>&Crs_ID=<?= $Crs_ID ?>"
                       class="action-btn btn-start">
                        <i class="bi bi-play-fill"></i> Start Exercise
                    </a>

                    <?php if ($role == "admin" || $role == "owner"): ?>

                        <!-- Edit -->
                        <a href="manage-questions.php?Tr_ID=<?= $training['Tr_ID'] ?>&Crs_ID=<?= $Crs_ID ?>"
                           class="action-btn btn-edit">
                            <i class="bi bi-pencil"></i> Manage Questions
                        </a>

                        <!-- Delete -->
                        <form method="post" action="delete-exercise.php"
                              onsubmit="return confirm('Are you sure you want to delete this exercise? All questions will be deleted.');"
                              style="display:inline;">
                            <input type="hidden" name="Tr_ID" value="<?= $training['Tr_ID'] ?>">
                            <input type="hidden" name="Crs_ID" value="<?= $Crs_ID ?>">
                            <button type="submit" class="action-btn btn-delete">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>

                    <?php endif; ?>

                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

</body>
</html>
