<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$Stud_ID = $_SESSION['student_id'];
$Att_ID = $_GET['Att_ID'] ?? 0;

$attempt_stmt = $conn->prepare("
    SELECT a.*, t.Type, t.Time, c.Name as course_name, c.Crs_ID
    FROM ATTEMPT a
    JOIN TRAINING t ON a.Tr_ID = t.Tr_ID
    JOIN COURSE c ON t.Crs_ID = c.Crs_ID
    WHERE a.Att_ID = ? AND a.Stud_ID = ?
");
$attempt_stmt->bind_param("ii", $Att_ID, $Stud_ID);
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows == 0) {
    die("Attempt not found!");
}

$attempt = $attempt_result->fetch_assoc();
$attempt_stmt->close();

$questions_stmt = $conn->prepare("
    SELECT q.Q_ID, q.Text as question_text, q.Points,
           c.Ch_ID, c.Text as choice_text, c.Is_Correct,
           a.Is_Ans_Correct
    FROM QUESTION q
    JOIN TRAINING t ON q.Tr_ID = t.Tr_ID
    JOIN CHOICE c ON q.Q_ID = c.Q_ID
    LEFT JOIN ANSWER a ON c.Ch_ID = a.Ch_ID AND a.Att_ID = ?
    WHERE t.Tr_ID = ?
    ORDER BY q.Q_ID, c.Ch_ID
");
$questions_stmt->bind_param("ii", $Att_ID, $attempt['Tr_ID']);
$questions_stmt->execute();
$questions_result = $questions_stmt->get_result();

$questions = [];
while ($row = $questions_result->fetch_assoc()) {
    $q_id = $row['Q_ID'];
    
    if (!isset($questions[$q_id])) {
        $questions[$q_id] = [
            'text' => $row['question_text'],
            'points' => $row['Points'],
            'choices' => [],
            'user_choice' => null,
            'is_correct' => false
        ];
    }
    
    $questions[$q_id]['choices'][$row['Ch_ID']] = [
        'text' => $row['choice_text'],
        'is_correct' => $row['Is_Correct'],
        'is_selected' => $row['Is_Ans_Correct'] !== null
    ];
    
    if ($row['Is_Ans_Correct'] !== null) {
        $questions[$q_id]['user_choice'] = $row['Ch_ID'];
        $questions[$q_id]['is_correct'] = $row['Is_Ans_Correct'];
    }
}
$questions_stmt->close();
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Answers</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary-color: #00334e;
            --secondary-color: #4dc8ff;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }
        
        * {
            font-family: 'El Messiri', sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            padding-bottom: 50px;
        }
        
        .review-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .summary-card {
            background: linear-gradient(135deg, var(--primary-color), #00587a);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .question-review {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .question-review.correct {
            border-color: var(--success-color);
            background: #d4edda;
        }
        
        .question-review.incorrect {
            border-color: var(--danger-color);
            background: #f8d7da;
        }
        
        .question-number {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .question-text {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }
        
        .choice-item {
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }
        
        .choice-correct {
            background: #d4edda;
            border-left: 4px solid var(--success-color);
        }
        
        .choice-incorrect {
            background: #f8d7da;
            border-left: 4px solid var(--danger-color);
        }
        
        .choice-selected {
            background: #fff3cd;
            border-left: 4px solid var(--warning-color);
        }
        
        .choice-normal {
            background: #f8f9fa;
            border-left: 4px solid #e9ecef;
        }
        
        .choice-status {
            margin-left: auto;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .status-correct {
            color: var(--success-color);
        }
        
        .status-incorrect {
            color: var(--danger-color);
        }
        
        .back-btn {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            border: none;
            color: white;
            font-weight: 700;
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(77, 200, 255, 0.4);
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-4">
    <a href="manage-exercises.php?Crs_ID=<?= $attempt['Crs_ID'] ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Exercises
    </a>
    
    <div class="summary-card">
        <h3 class="text-center mb-3">Review Your Answers</h3>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="fs-4 fw-bold"><?= $attempt['Score'] ?></div>
                <div>Your Score</div>
            </div>
            <div class="col-md-3">
                <div class="fs-4 fw-bold"><?= count($questions) ?></div>
                <div>Total Questions</div>
            </div>
            <div class="col-md-3">
                <div class="fs-4 fw-bold">
                    <?php
                    $correct_count = 0;
                    foreach ($questions as $question) {
                        if ($question['is_correct']) $correct_count++;
                    }
                    echo $correct_count;
                    ?>
                </div>
                <div>Correct Answers</div>
            </div>
            <div class="col-md-3">
                <div class="fs-4 fw-bold"><?= round(($correct_count / count($questions)) * 100) ?>%</div>
                <div>Success Rate</div>
            </div>
        </div>
    </div>
    
    <div class="review-container">
        <?php foreach ($questions as $q_index => $question): 
            $is_correct = $question['is_correct'];
        ?>
            <div class="question-review <?= $is_correct ? 'correct' : 'incorrect' ?>">
                <div class="question-number">
                    Question <?= $q_index + 1 ?>
                    <span class="badge <?= $is_correct ? 'bg-success' : 'bg-danger' ?> float-end">
                        <?= $question['points'] ?> points
                    </span>
                </div>
                
                <div class="question-text"><?= htmlspecialchars($question['text']) ?></div>
                
                <div class="choices-list">
                    <?php foreach ($question['choices'] as $ch_id => $choice): 
                        $is_selected = ($question['user_choice'] == $ch_id);
                        $class = '';
                        $status = '';
                        
                        if ($choice['is_correct']) {
                            $class = 'choice-correct';
                            $status = '<span class="choice-status status-correct">Correct Answer</span>';
                        } elseif ($is_selected && !$choice['is_correct']) {
                            $class = 'choice-incorrect';
                            $status = '<span class="choice-status status-incorrect">Your Answer</span>';
                        } elseif ($is_selected) {
                            $class = 'choice-selected';
                            $status = '<span class="choice-status status-correct">Your Answer</span>';
                        } else {
                            $class = 'choice-normal';
                        }
                    ?>
                        <div class="choice-item <?= $class ?>">
                            <?= htmlspecialchars($choice['text']) ?>
                            <?= $status ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-3">
                    <small class="<?= $is_correct ? 'text-success' : 'text-danger' ?>">
                        <i class="bi <?= $is_correct ? 'bi-check-circle' : 'bi-x-circle' ?>"></i>
                        <?= $is_correct ? 'Your answer is correct!' : 'Your answer is incorrect.' ?>
                    </small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
