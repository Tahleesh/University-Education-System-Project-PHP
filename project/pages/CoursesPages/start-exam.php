<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$Stud_ID = $_SESSION['student_id'];
$Tr_ID = $_GET['Tr_ID'] ?? 0;
$Crs_ID = $_GET['Crs_ID'] ?? 1;


$training_stmt = $conn->prepare("SELECT * FROM TRAINING WHERE Tr_ID = ? AND Crs_ID = ?");
$training_stmt->bind_param("ii", $Tr_ID, $Crs_ID);
$training_stmt->execute();
$training_result = $training_stmt->get_result();

if ($training_result->num_rows == 0) {
    die("Training not found!");
}

$training = $training_result->fetch_assoc();
$training_stmt->close();


$question_stmt = $conn->prepare("SELECT COUNT(*) as total FROM QUESTION WHERE Tr_ID = ?");
$question_stmt->bind_param("i", $Tr_ID);
$question_stmt->execute();
$question_result = $question_stmt->get_result();
$question_count = $question_result->fetch_assoc()['total'];
$question_stmt->close();


if ($question_count < 5) {
    die("Not enough questions in this exercise!");
}


$attempt_stmt = $conn->prepare("
    SELECT Att_ID FROM ATTEMPT 
    WHERE Stud_ID = ? AND Tr_ID = ? AND End_Time IS NULL 
    ORDER BY Start_Time DESC LIMIT 1
");
$attempt_stmt->bind_param("ii", $Stud_ID, $Tr_ID);
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows > 0) {
   
    $active_attempt = $attempt_result->fetch_assoc();
    $attempt_stmt->close();

    
    if (isset($_SESSION['exam_data']) && 
        isset($_SESSION['exam_data']['Att_ID']) && 
        $_SESSION['exam_data']['Att_ID'] == $active_attempt['Att_ID']) {

        header("Location: take-exam.php?Att_ID=" . $active_attempt['Att_ID']);
        exit;
    } else {
     
        $close_stmt = $conn->prepare("UPDATE ATTEMPT SET End_Time = NOW() WHERE Att_ID = ?");
        $close_stmt->bind_param("i", $active_attempt['Att_ID']);
        $close_stmt->execute();
        $close_stmt->close();
    
    }
} else {
    $attempt_stmt->close();
}


$start_time = date("Y-m-d H:i:s");
$insert_stmt = $conn->prepare("
    INSERT INTO ATTEMPT (Stud_ID, Tr_ID, Start_Time, Score) 
    VALUES (?, ?, ?, 0)
");
$insert_stmt->bind_param("iis", $Stud_ID, $Tr_ID, $start_time);
$insert_stmt->execute();
$Att_ID = $insert_stmt->insert_id;
$insert_stmt->close();


$limit = min($question_count, 50);
$question_stmt = $conn->prepare("
    SELECT Q_ID FROM QUESTION 
    WHERE Tr_ID = ? 
    ORDER BY RAND() 
    LIMIT ?
");
$question_stmt->bind_param("ii", $Tr_ID, $limit);
$question_stmt->execute();
$question_result = $question_stmt->get_result();

$questions = [];
while ($row = $question_result->fetch_assoc()) {
    $questions[] = $row['Q_ID'];
}
$question_stmt->close();


$_SESSION['exam_data'] = [
    'Att_ID' => $Att_ID,
    'Tr_ID' => $Tr_ID,
    'Crs_ID' => $Crs_ID,
    'questions' => $questions,
    'current_question' => 0,
    'answers' => [],
    'start_time' => $start_time,
    'time_limit' => $training['Time'] * 60 
];


header("Location: take-exam.php?Att_ID=" . $Att_ID);
exit;
