<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id']) || !isset($_SESSION['exam_data'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$Stud_ID = $_SESSION['student_id'];
$exam_data = $_SESSION['exam_data'];
$Att_ID = $exam_data['Att_ID'] ?? 0;

$attempt_stmt = $conn->prepare("
    SELECT * FROM ATTEMPT 
    WHERE Att_ID = ? AND Stud_ID = ? AND End_Time IS NULL
");
$attempt_stmt->bind_param("ii", $Att_ID, $Stud_ID);
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows == 0) {
    die("Invalid or already submitted attempt!");
}
$attempt = $attempt_result->fetch_assoc();
$attempt_stmt->close();

$student_stmt = $conn->prepare("SELECT Fname, Lname FROM STUDENT WHERE Stud_ID = ?");
$student_stmt->bind_param("i", $Stud_ID);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();
$student_stmt->close();

$questions = $exam_data['questions'] ?? [];
$answers   = $exam_data['answers'] ?? [];

if (empty($questions)) {
    die("No questions found!");
}

$max_stmt = $conn->prepare("
    SELECT SUM(Points) AS max_points, COUNT(*) AS total_questions
    FROM QUESTION WHERE Tr_ID = ?
");
$max_stmt->bind_param("i", $attempt['Tr_ID']);
$max_stmt->execute();
$max_row = $max_stmt->get_result()->fetch_assoc();
$max_stmt->close();

$total_questions = (int)$max_row['total_questions'];
$max_points = (int)$max_row['max_points'];

$del = $conn->prepare("DELETE FROM ANSWER WHERE Att_ID = ?");
$del->bind_param("i", $Att_ID);
$del->execute();
$del->close();

$insertAns = $conn->prepare("
    INSERT INTO ANSWER (Att_ID, Ch_ID, Is_Ans_Correct)
    VALUES (?, ?, ?)
");

$score = 0;
$questionsAnswered = 0;
$correctAnswers = 0;
$wrongAnswers = 0;

foreach ($questions as $q_id) {
    if (!isset($answers[$q_id])) continue;

    $ch_id = (int)$answers[$q_id];
    $questionsAnswered++;

    $stmt = $conn->prepare("
        SELECT c.Is_Correct, q.Points
        FROM CHOICE c
        JOIN QUESTION q ON c.Q_ID = q.Q_ID
        WHERE c.Ch_ID = ?
    ");
    $stmt->bind_param("i", $ch_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) continue;

    $is_correct = (int)$row['Is_Correct'];
    $points = (int)$row['Points'];

    if ($is_correct) {
        $correctAnswers++;
        $score += $points;
    } else {
        $wrongAnswers++;
    }

    $insertAns->bind_param("iii", $Att_ID, $ch_id, $is_correct);
    $insertAns->execute();
}

$insertAns->close();

$end_time = date("Y-m-d H:i:s");

$update_stmt = $conn->prepare("
    UPDATE ATTEMPT SET End_Time = ?, Score = ? WHERE Att_ID = ?
");
$update_stmt->bind_param("sii", $end_time, $score, $Att_ID);
$update_stmt->execute();
$update_stmt->close();

$training_stmt = $conn->prepare("
    SELECT t.*, c.Name AS course_name 
    FROM TRAINING t
    JOIN COURSE c ON t.Crs_ID = c.Crs_ID
    WHERE t.Tr_ID = ?
");
$training_stmt->bind_param("i", $attempt['Tr_ID']);
$training_stmt->execute();
$training = $training_stmt->get_result()->fetch_assoc();
$training_stmt->close();

$time_spent = gmdate("i:s", strtotime($end_time) - strtotime($attempt['Start_Time']));

unset($_SESSION['exam_data']);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Exam Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body{
            background:#f5f5f5;
            padding:30px;
            font-family:"El Messiri",sans-serif;
            background: url(../../assist/imge/mainback.png) no-repeat center/cover fixed;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }
        .result-box{
            background:white;
            padding:25px;
            border-radius:10px;
            width:800px;
            box-shadow:0 0 15px rgba(0,0,0,0.2);
            animation: fadeIn 0.4s ease-in-out;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
            transition:0.2s;
        }
        th{
            background:#00334e;
            color:white;
        }
        td:hover{
            transform:scale(1.08);
            background:#e9f4ff;
            box-shadow:0px 0px 10px rgba(0,0,0,0.2);
            cursor:pointer;
        }
        .btn-custom{width:32%;}
       
    </style>
</head>

<body>

<div class="result-box">

    <h3 class="text-center mb-4">Exam Result Summary</h3>

    <table>
        <tr>
            <th>Student Name</th>
            <td><?= htmlspecialchars($student['Fname'] . " " . $student['Lname']) ?></td>
        </tr>
        <tr>
            <th>Student ID</th>
            <td><?= $Stud_ID ?></td>
        </tr>
        <tr>
            <th>Score</th>
            <td><?= $score ?> / <?= $max_points ?></td>
        </tr>
        <tr>
            <th>Total Questions</th>
            <td><?= $total_questions ?></td>
        </tr>
        <tr>
            <th>Answered</th>
            <td><?= $questionsAnswered ?></td>
        </tr>
        <tr>
            <th>Correct Answers</th>
            <td class="text-success"><?= $correctAnswers ?></td>
        </tr>
        <tr>
            <th>Wrong Answers</th>
            <td class="text-danger"><?= $wrongAnswers ?></td>
        </tr>
        <tr>
            <th>Start Time</th>
            <td><?= date('h:i A', strtotime($attempt['Start_Time'])) ?></td>
        </tr>
        <tr>
            <th>End Time</th>
            <td><?= date('h:i A', strtotime($end_time)) ?></td>
        </tr>
        <tr>
            <th>Time Spent</th>
            <td><?= $time_spent ?></td>
        </tr>
    </table>

    <div class="text-center mt-4 d-flex justify-content-between">
        <a href="start-exam.php?Tr_ID=<?= $attempt['Tr_ID'] ?>&Crs_ID=<?= $training['Crs_ID'] ?>" 
           class="btn btn-primary btn-custom">Retake</a>

        <a href="review-exam.php?Att_ID=<?= $Att_ID ?>" 
           class="btn btn-warning btn-custom">Review</a>

        <a href="../mainPages/mainPages.php" 
           class="btn btn-secondary btn-custom">Home</a>
    </div>

</div>

</body>
</html>
