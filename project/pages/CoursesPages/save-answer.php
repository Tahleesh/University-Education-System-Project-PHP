<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id']) || !isset($_SESSION['exam_data'])) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

$Stud_ID = $_SESSION['student_id'];
$Att_ID = $_GET['Att_ID'] ?? 0;


$attempt_stmt = $conn->prepare("SELECT * FROM ATTEMPT WHERE Att_ID = ? AND Stud_ID = ? AND End_Time IS NULL");
$attempt_stmt->bind_param("ii", $Att_ID, $Stud_ID);
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid attempt']);
    exit;
}
$attempt_stmt->close();


$exam_data = $_SESSION['exam_data'];
$action = $_POST['action'] ?? '';

if ($action == 'save' || $action == 'auto_save') {
    $current_question = $_POST['current_question'] ?? 0;
    $selected_choice = $_POST['choice'] ?? null;
    
    if ($selected_choice !== null) {
        $question_id = $exam_data['questions'][$current_question];
        $exam_data['answers'][$question_id] = $selected_choice;
        
   
        $check_stmt = $conn->prepare("
            SELECT Ans_ID FROM ANSWER 
            WHERE Att_ID = ? AND Ch_ID = ? AND EXISTS (
                SELECT 1 FROM CHOICE WHERE Ch_ID = ? AND Q_ID = ?
            )
        ");
        $check_stmt->bind_param("iiii", $Att_ID, $selected_choice, $selected_choice, $question_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            $insert_stmt = $conn->prepare("
                INSERT INTO ANSWER (Att_ID, Ch_ID, Is_Ans_Correct) 
                SELECT ?, ?, c.Is_Correct 
                FROM CHOICE c 
                WHERE c.Ch_ID = ?
            ");
            $insert_stmt->bind_param("iii", $Att_ID, $selected_choice, $selected_choice);
            $insert_stmt->execute();
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
} elseif ($action == 'goto') {
    $goto_question = $_POST['goto_question'] ?? 0;
    $exam_data['current_question'] = $goto_question;
}

$_SESSION['exam_data'] = $exam_data;

echo json_encode(['success' => true]);
exit;