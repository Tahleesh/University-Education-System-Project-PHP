<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$role = $_SESSION['Role'] ?? "";
if ($role != "admin" && $role != "owner") {
    die("Unauthorized access");
}

$Crs_ID = $_GET['Crs_ID'] ?? 1;
$type   = $_GET['type'] ?? 'midterm'; 

$sql = "SELECT Name FROM COURSE WHERE Crs_ID = '$Crs_ID'";
$result = $conn->query($sql);
$course = $result->fetch_assoc();
$course_name = $course['Name'] ?? "Course";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $time = $_POST['time'] ?? 30;
    $question_count = $_POST['question_count'] ?? 10;
    $Added_By = $_SESSION['student_id'];

    $sql2 = "INSERT INTO TRAINING (Type, Time, Crs_ID, Added_By)
             VALUES ('$type', '$time', '$Crs_ID', '$Added_By')";

    if ($conn->query($sql2)) {

        $Tr_ID = $conn->insert_id;

        if ($type == 'midterm') {
            header("Location: midterm-exercises.php?Crs_ID=$Crs_ID");
        } else {
            header("Location: final-exercises.php?Crs_ID=$Crs_ID");
        }
        exit;

    } else {
        $error = "Error creating exercise: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add <?= ucfirst($type) ?> Exercise - <?php echo htmlspecialchars($course_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'El Messiri', sans-serif;
            background-color: #f0f8ff;
            padding-bottom: 50px;
        }
        
        /* Breadcrumb */
        .breadcrumb-box {
            background: rgba(0, 51, 78, 0.9);
            border-radius: 15px;
            padding: 15px 25px;
            margin: 20px auto;
            max-width: 95%;
        }
        
        .breadcrumb a {
            color: white !important;
            font-weight: 600;
        }
        
        .breadcrumb-item.active {
            color: #28a745 !important;
            font-weight: 700;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 51, 78, 0.15);
            max-width: 600px;
            margin: 30px auto;
            border-top: 5px solid #28a745;
        }
        
        .form-title {
            color: #00334e;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .form-title i {
            color: #28a745;
            margin-right: 10px;
        }
        
        .form-label {
            font-weight: 600;
            color: #00334e;
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #4dc8ff;
            box-shadow: 0 0 0 0.25rem rgba(77, 200, 255, 0.25);
        }
        
        .form-text {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        /* Buttons */
        .btn-submit {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-submit:hover {
            background: #218838;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .btn-back:hover {
            background: #495057;
            color: white;
        }
        
        /* Exercise Type Badge */
        .type-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .midterm-badge {
            background: #ff6b6b;
            color: white;
        }
        
        .final-badge {
            background: #4ecdc4;
            color: white;
        }
        
        .info-box {
            background: #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .info-title {
            color: #00334e;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .info-text {
            color: #666;
            margin: 0;
        }
    </style>
</head>

<body>

<div class="container mt-3">
    <!-- Back Button -->
    <?php
    $back_link = $type == 'midterm' ? 
        "midterm-exercises.php?Crs_ID=" . $Crs_ID : 
        "final-exercises.php?Crs_ID=" . $Crs_ID;
    ?>
    <a href="<?= $back_link ?>" class="btn-back">
        <i class="bi bi-arrow-left"></i> Back to <?= ucfirst($type) ?> Exercises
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
            <li class="breadcrumb-item active">Add <?= ucfirst($type) ?> Exercise</li>
        </ol>
    </div>
    
    <!-- Form Card -->
    <div class="form-card">
        <div class="text-center mb-4">
            <span class="type-badge <?= $type == 'midterm' ? 'midterm-badge' : 'final-badge' ?>">
                <i class="bi <?= $type == 'midterm' ? 'bi-file-earmark-text' : 'bi-journal-text' ?>"></i>
                <?= ucfirst($type) ?> Exercise
            </span>
        </div>
        
        <h2 class="form-title">
            <i class="bi bi-plus-circle"></i> Add New <?= ucfirst($type) ?> Exercise
        </h2>
        
        <div class="info-box">
            <div class="info-title">Course: <?php echo htmlspecialchars($course_name); ?></div>
            <p class="info-text">You are creating a new <?= $type ?> exercise for this course.</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="type" value="<?= $type ?>">
            
            <div class="mb-4">
                <label class="form-label">Time Limit (minutes)</label>
                <input type="number" class="form-control" name="time" value="30" min="1" max="180" required>
                <div class="form-text">Recommended: 30-60 minutes for standard exercises</div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Number of Questions</label>
                <input type="number" class="form-control" name="question_count" value="10" min="1" max="100" required>
                <div class="form-text">Number of questions in this exercise</div>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="bi bi-check-circle"></i> Create Exercise
            </button>
        </form>
    </div>
</div>

</body>
</html>
