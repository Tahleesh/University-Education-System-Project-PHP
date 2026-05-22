<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id']) || !isset($_SESSION['exam_data'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$Stud_ID = $_SESSION['student_id'];
$Att_ID  = $_GET['Att_ID'] ?? 0;


$attempt_stmt = $conn->prepare("
    SELECT a.*, t.Time as time_limit 
    FROM ATTEMPT a
    JOIN TRAINING t ON a.Tr_ID = t.Tr_ID
    WHERE a.Att_ID = ? AND a.Stud_ID = ? AND a.End_Time IS NULL
");
$attempt_stmt->bind_param("ii", $Att_ID, $Stud_ID);
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows == 0) {
    die("Invalid or completed attempt!");
}

$attempt = $attempt_result->fetch_assoc();
$attempt_stmt->close();


$exam_data = $_SESSION['exam_data'];
if ($exam_data['Att_ID'] != $Att_ID) {
    die("Session mismatch!");
}

$total_questions = count($exam_data['questions']);


if (isset($_GET['q'])) {
    $qIndex = (int)$_GET['q'];
    if ($qIndex >= 0 && $qIndex < $total_questions) {
        $exam_data['current_question'] = $qIndex;
        $_SESSION['exam_data'] = $exam_data;
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action           = $_POST['action'] ?? '';
    $current_question = (int)($_POST['current_question'] ?? 0);
    $selected_choice  = $_POST['choice'] ?? null;

  
    if ($selected_choice !== null) {
        $question_id = $exam_data['questions'][$current_question];
        $exam_data['answers'][$question_id] = $selected_choice;
    }

    
    $_SESSION['exam_data'] = $exam_data;

   
    switch ($action) {
        case 'next':
            $current_question++;
            break;
        case 'prev':
            $current_question--;
            break;
        case 'finish':
            header("Location: submit-exam.php?Att_ID=" . $Att_ID);
            exit;
    }

    
    if ($current_question < 0) {
        $current_question = 0;
    }
    if ($current_question > $total_questions - 1) {
        $current_question = $total_questions - 1;
    }

    $exam_data['current_question'] = $current_question;
    $_SESSION['exam_data'] = $exam_data;

    
    header("Location: take-exam.php?Att_ID=" . $Att_ID);
    exit;
}


$current_question = $exam_data['current_question'];
$question_id      = $exam_data['questions'][$current_question];


$question_stmt = $conn->prepare("
    SELECT Q_ID, Text, Type, Points 
    FROM QUESTION 
    WHERE Q_ID = ?
");
$question_stmt->bind_param("i", $question_id);
$question_stmt->execute();
$question_result = $question_stmt->get_result();
$question = $question_result->fetch_assoc();
$question_stmt->close();


$choice_stmt = $conn->prepare("
    SELECT Ch_ID, Text 
    FROM CHOICE 
    WHERE Q_ID = ? 
    ORDER BY Ch_ID ASC
");
$choice_stmt->bind_param("i", $question_id);
$choice_stmt->execute();
$choice_result = $choice_stmt->get_result();
$choices = [];
while ($row = $choice_result->fetch_assoc()) {
    $choices[] = $row;
}
$choice_stmt->close();


$selected_choice = $exam_data['answers'][$question_id] ?? null;


$start_time      = strtotime($exam_data['start_time']);
$current_time    = time();
$time_elapsed    = $current_time - $start_time;
$time_remaining  = max(0, $exam_data['time_limit'] - $time_elapsed);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise - Question <?= $current_question + 1 ?></title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        :root {
            --primary-color: #00334e;
            --secondary-color: #4dc8ff;
            --accent-color: #00a8ff;
            --light-bg: #f0f8ff;
            --card-shadow: 0 8px 25px rgba(0, 51, 78, 0.15);
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }
        * { font-family: 'El Messiri', sans-serif; }
        body {
            background-color: var(--light-bg);
            color: var(--primary-color);
            padding-bottom: 50px;
        }
        .exam-header {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .timer-container {
            background: linear-gradient(135deg, var(--primary-color), #00587a);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            min-width: 200px;
        }
        .timer-text { font-size: 0.9rem; opacity: 0.8; }
        .timer-value {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 5px 0;
        }
        .progress-container { flex: 1; margin: 0 30px; }
        .question-counter {
            background: var(--secondary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
        }
        .question-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        .question-number {
            font-size: 1.2rem;
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 10px;
        }
        .question-text {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 25px;
            line-height: 1.6;
        }
        .choices-container { margin-top: 20px; }
        .choice-item {
            margin-bottom: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .choice-item:hover {
            border-color: var(--secondary-color);
            background: #f8f9fa;
            transform: translateX(5px);
        }
        .choice-item.selected {
            border-color: var(--success-color);
            background: #d4edda;
        }
        .choice-letter {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--secondary-color);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 15px;
            font-weight: 700;
        }
        .choice-text { font-size: 1.1rem; }
        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .nav-btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-prev {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
        }
        .btn-next {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
        }
        .btn-finish {
            background: linear-gradient(135deg, var(--success-color), #20c997);
            color: white;
        }
        .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .question-points {
            position: absolute;
            top: 30px;
            right: 30px;
            background: #e9ecef;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
        }
        .questions-progress {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        .progress-dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration:none;
            font-weight:600;
        }
        .progress-dot.unanswered {
            background: #e9ecef;
            color: #6c757d;
            border: 2px solid #dee2e6;
        }
        .progress-dot.answered {
            background: var(--success-color);
            color: white;
        }
        .progress-dot.current {
            background: var(--secondary-color);
            color: white;
            transform: scale(1.1);
        }
        .progress-dot:hover { transform: scale(1.1); }
    </style>
</head>

<body>

<div class="container mt-4">

    <div class="exam-header">
        <div class="question-counter">
            Question <?= $current_question + 1 ?> of <?= $total_questions ?>
        </div>

        <div class="progress-container">
            <div class="progress" style="height: 20px;">
                <div class="progress-bar" role="progressbar" 
                     style="width: <?= (($current_question + 1) / $total_questions) * 100 ?>%">
                </div>
            </div>
        </div>

        <div class="timer-container">
            <div class="timer-text">Time Remaining</div>
            <div class="timer-value" id="timer"><?= gmdate("H:i:s", $time_remaining) ?></div>
        </div>
    </div>


    <div class="questions-progress">
        <?php for ($i = 0; $i < $total_questions; $i++):
            $question_id_temp = $exam_data['questions'][$i];
            $is_answered = isset($exam_data['answers'][$question_id_temp]);
            $dotClass = ($i == $current_question)
                ? 'current'
                : ($is_answered ? 'answered' : 'unanswered');
        ?>
            <a class="progress-dot <?= $dotClass ?>"
               href="take-exam.php?Att_ID=<?= $Att_ID ?>&q=<?= $i ?>">
                <?= $i + 1 ?>
            </a>
        <?php endfor; ?>
    </div>


    <form method="POST" id="examForm">
        <div class="question-card position-relative">
            <span class="question-points"><?= $question['Points'] ?> points</span>

            <div class="question-number">Question <?= $current_question + 1 ?></div>
            <div class="question-text"><?= htmlspecialchars($question['Text']) ?></div>

            <div class="choices-container">
                <?php foreach ($choices as $index => $choice):
                    $letter = chr(65 + $index);
                    $is_selected = ($selected_choice == $choice['Ch_ID']);
                ?>
                    <div class="choice-item <?= $is_selected ? 'selected' : '' ?>" 
                         onclick="selectChoice(<?= $choice['Ch_ID'] ?>)">
                        <div class="d-flex align-items-center">
                            <span class="choice-letter"><?= $letter ?></span>
                            <span class="choice-text"><?= htmlspecialchars($choice['Text']) ?></span>
                        </div>
                        <input type="radio" name="choice" value="<?= $choice['Ch_ID'] ?>" 
                               <?= $is_selected ? 'checked' : '' ?> hidden>
                    </div>
                <?php endforeach; ?>
            </div>

            <input type="hidden" name="current_question" value="<?= $current_question ?>">
        </div>


        <div class="navigation-buttons">
            <?php if ($current_question > 0): ?>
                <button type="submit" name="action" value="prev" class="nav-btn btn-prev">
                    <i class="bi bi-arrow-left"></i> Previous
                </button>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <?php if ($current_question < $total_questions - 1): ?>
                <button type="submit" name="action" value="next" class="nav-btn btn-next">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            <?php else: ?>
                <button type="submit" name="action" value="finish" class="nav-btn btn-finish">
                    <i class="bi bi-check-circle"></i> Finish Exam
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
    let timeRemaining = <?= $time_remaining ?>;

    function updateTimer() {
        if (timeRemaining <= 0) {
            document.getElementById('timer').textContent = "00:00:00";
            alert("Time's up! Submitting your exam...");
            document.querySelector('button[name="action"][value="finish"]').click();
            return;
        }

        timeRemaining--;

        const hours   = Math.floor(timeRemaining / 3600);
        const minutes = Math.floor((timeRemaining % 3600) / 60);
        const seconds = timeRemaining % 60;

        document.getElementById('timer').textContent =
            `${hours.toString().padStart(2,'0')}:` +
            `${minutes.toString().padStart(2,'0')}:` +
            `${seconds.toString().padStart(2,'0')}`;
    }

    setInterval(updateTimer, 1000);

    function selectChoice(choiceId) {
        document.querySelectorAll('.choice-item').forEach(item => {
            item.classList.remove('selected');
        });

        const selectedItem = document.querySelector(`.choice-item input[value="${choiceId}"]`);
        if (selectedItem) {
            selectedItem.checked = true;
            selectedItem.closest('.choice-item').classList.add('selected');
        }
    }
</script>
</body>
</html>
