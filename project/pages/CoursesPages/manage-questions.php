<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$role    = $_SESSION['Role'] ?? "";
$Stud_ID = $_SESSION['student_id'] ?? 0;
$Crs_ID  = $_GET['Crs_ID'] ?? 1;
$Tr_ID   = $_GET['Tr_ID'] ?? 0;


$training_stmt = $conn->prepare("SELECT * FROM TRAINING WHERE Tr_ID = ? AND Crs_ID = ?");
$training_stmt->bind_param("ii", $Tr_ID, $Crs_ID);
$training_stmt->execute();
$training_result = $training_stmt->get_result();

if ($training_result->num_rows == 0) {
    die("Training not found!");
}
$training = $training_result->fetch_assoc();
$training_stmt->close();


$course_stmt = $conn->prepare("SELECT Name FROM COURSE WHERE Crs_ID = ?");
$course_stmt->bind_param("i", $Crs_ID);
$course_stmt->execute();
$course_result = $course_stmt->get_result();
$course       = $course_result->fetch_assoc();
$course_name  = $course['Name'] ?? "Course";
$course_stmt->close();

$stmt = $conn->prepare("
    SELECT Q_ID, Text, Type, Points 
    FROM QUESTION 
    WHERE Tr_ID = ? 
    ORDER BY Q_ID ASC
");
$stmt->bind_param("i", $Tr_ID);
$stmt->execute();
$result    = $stmt->get_result();
$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
$stmt->close();


foreach ($questions as &$question) {
    $choice_stmt = $conn->prepare("
        SELECT Ch_ID, Text, Is_Correct 
        FROM CHOICE 
        WHERE Q_ID = ? 
        ORDER BY Ch_ID ASC
    ");
    $choice_stmt->bind_param("i", $question['Q_ID']);
    $choice_stmt->execute();
    $choice_result          = $choice_stmt->get_result();
    $question['choices']    = [];
    while ($choice = $choice_result->fetch_assoc()) {
        $question['choices'][] = $choice;
    }
    $choice_stmt->close();
}
unset($question);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action   = $_POST['action'] ?? '';
    $response = ['success' => false, 'message' => ''];

    if ($role != "admin" && $role != "owner") {
        $response['message'] = 'Unauthorized access';
        echo json_encode($response);
        exit();
    }

    switch ($action) {
        case 'add_question':
            $text    = trim($_POST['text'] ?? '');
            $type    = trim($_POST['type'] ?? 'MCQ');
            $points  = intval($_POST['points'] ?? 1);
            $choices = $_POST['choices'] ?? [];
            $correct_choices = $_POST['correct_choices'] ?? [];

            if (!empty($text)) {
                $stmt = $conn->prepare("INSERT INTO QUESTION (Text, Type, Points, Tr_ID) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssii", $text, $type, $points, $Tr_ID);

                if ($stmt->execute()) {
                    $Q_ID = $stmt->insert_id;

                    foreach ($choices as $index => $choice_text) {
                        $choice_text = trim($choice_text);
                        if ($choice_text === '') continue;
                        $is_correct = in_array((string)$index, $correct_choices) ? 1 : 0;
                        $choice_stmt = $conn->prepare("INSERT INTO CHOICE (Text, Is_Correct, Q_ID) VALUES (?, ?, ?)");
                        $choice_stmt->bind_param("sii", $choice_text, $is_correct, $Q_ID);
                        $choice_stmt->execute();
                        $choice_stmt->close();
                    }

                    $response['success'] = true;
                    $response['message'] = 'Question added successfully!';
                    $response['new_id']  = $Q_ID;
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }
                $stmt->close();
            } else {
                $response['message'] = 'Question text is required!';
            }
            break;

        case 'edit_question':
            $Q_ID    = intval($_POST['Q_ID'] ?? 0);
            $text    = trim($_POST['text'] ?? '');
            $type    = trim($_POST['type'] ?? 'MCQ');
            $points  = intval($_POST['points'] ?? 1);
            $choices = $_POST['choices'] ?? [];
            $choice_ids = $_POST['choice_ids'] ?? [];
            $correct_choices = $_POST['correct_choices'] ?? [];

            if ($Q_ID > 0 && !empty($text)) {
                $stmt = $conn->prepare("UPDATE QUESTION SET Text = ?, Type = ?, Points = ? WHERE Q_ID = ?");
                $stmt->bind_param("ssii", $text, $type, $points, $Q_ID);

                if ($stmt->execute()) {
                    foreach ($choices as $index => $choice_text) {
                        $choice_text = trim($choice_text);
                        if ($choice_text === '') {
                            if (isset($choice_ids[$index]) && $choice_ids[$index] > 0) {
                                $del_stmt = $conn->prepare("DELETE FROM CHOICE WHERE Ch_ID = ?");
                                $del_stmt->bind_param("i", $choice_ids[$index]);
                                $del_stmt->execute();
                                $del_stmt->close();
                            }
                            continue;
                        }
                        $is_correct = in_array((string)$index, $correct_choices) ? 1 : 0;

                        if (isset($choice_ids[$index]) && $choice_ids[$index] > 0) {
                            $choice_stmt = $conn->prepare("UPDATE CHOICE SET Text = ?, Is_Correct = ? WHERE Ch_ID = ?");
                            $choice_stmt->bind_param("sii", $choice_text, $is_correct, $choice_ids[$index]);
                        } else {
                            $choice_stmt = $conn->prepare("INSERT INTO CHOICE (Text, Is_Correct, Q_ID) VALUES (?, ?, ?)");
                            $choice_stmt->bind_param("sii", $choice_text, $is_correct, $Q_ID);
                        }
                        $choice_stmt->execute();
                        $choice_stmt->close();
                    }

                    $response['success'] = true;
                    $response['message'] = 'Question updated successfully!';
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }
                $stmt->close();
            } else {
                $response['message'] = 'Invalid data provided';
            }
            break;

        case 'delete_question':
            $Q_ID = intval($_POST['Q_ID'] ?? 0);
            if ($Q_ID > 0) {
                $stmt = $conn->prepare("DELETE FROM QUESTION WHERE Q_ID = ?");
                $stmt->bind_param("i", $Q_ID);
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Question deleted successfully!';
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }
                $stmt->close();
            } else {
                $response['message'] = 'Invalid question ID';
            }
            break;

        default:
            $response['message'] = 'Invalid action';
    }

    echo json_encode($response);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - <?= htmlspecialchars($course_name) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/manage.css">

</head>

<body>

<div class="container mt-4">

    <a href="manage-exercises.php?Crs_ID=<?= $Crs_ID ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Exercises
    </a>

    <h2 class="header-title text-center mb-4">
        Manage Questions - <?= htmlspecialchars($course_name) ?>
        <br>
        <small class="text-muted">Exercise Type: <?= $training['Type'] ?>, Time: <?= $training['Time'] ?> minutes</small>
    </h2>

    <?php if ($role == "admin" || $role == "owner"): ?>
        <div class="text-center mb-4">
            <button type="button" id="toggleAddCard" class="add-question-btn">
                <i class="bi bi-plus-circle"></i> Add New Question
            </button>
        </div>

       
        <div class="form-card mb-4 d-none" id="addQuestionCard">
            <h5 class="mb-3"><i class="bi bi-plus-circle"></i> Add New Question</h5>
            <form id="addQuestionForm" method="POST">
                <input type="hidden" name="action" value="add_question">
                <input type="hidden" name="Tr_ID" value="<?= $Tr_ID ?>">

                <div class="mb-3">
                    <label class="form-label">Question Text *</label>
                    <textarea class="form-control" name="text" rows="3" required></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Question Type *</label>
                        <select class="form-control" id="questionType" name="type" required>
                            <option value="MCQ">Multiple Choice (MCQ)</option>
                            <option value="True/False">True/False</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Points *</label>
                        <input type="number" class="form-control" name="points" value="1" min="1" max="10" required>
                    </div>
                </div>

                <label class="form-label">Choices *</label>
                <div id="choicesSection">
                    <div class="choice-row">
                        <div class="input-group">
                            <span class="input-group-text">A</span>
                            <input type="text" class="form-control choice-input" name="choices[0]" placeholder="Enter choice text" required>
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_choices[]" value="0" class="form-check-input">
                            </div>
                        </div>
                    </div>

                    <div class="choice-row">
                        <div class="input-group">
                            <span class="input-group-text">B</span>
                            <input type="text" class="form-control choice-input" name="choices[1]" placeholder="Enter choice text" required>
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_choices[]" value="1" class="form-check-input">
                            </div>
                        </div>
                    </div>

                    <div class="choice-row">
                        <div class="input-group">
                            <span class="input-group-text">C</span>
                            <input type="text" class="form-control choice-input" name="choices[2]" placeholder="Enter choice text">
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_choices[]" value="2" class="form-check-input">
                            </div>
                        </div>
                    </div>

                    <div class="choice-row">
                        <div class="input-group">
                            <span class="input-group-text">D</span>
                            <input type="text" class="form-control choice-input" name="choices[3]" placeholder="Enter choice text">
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_choices[]" value="3" class="form-check-input">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" id="addMoreChoices">+ Add More Choices</button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-choice-btn" id="removeLastChoice">- Remove Last Choice</button>
                </div>

                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-success">Add Question</button>
                </div>
            </form>
        </div>

        
        <div class="form-card mb-4 d-none" id="editQuestionCard">
            <h5 class="mb-3"><i class="bi bi-pencil"></i> Edit Question</h5>
            <form id="editQuestionForm" method="POST">
                <input type="hidden" name="action" value="edit_question">
                <input type="hidden" name="Q_ID" id="editQId">
                <input type="hidden" name="Tr_ID" value="<?= $Tr_ID ?>">

                <div class="mb-3">
                    <label class="form-label">Question Text *</label>
                    <textarea class="form-control" id="editQuestionText" name="text" rows="3" required></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Question Type *</label>
                        <select class="form-control" id="editQuestionType" name="type" required>
                            <option value="MCQ">Multiple Choice (MCQ)</option>
                            <option value="True/False">True/False</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Points *</label>
                        <input type="number" class="form-control" id="editQuestionPoints" name="points" min="1" max="10" required>
                    </div>
                </div>

                <label class="form-label">Choices *</label>
                <div id="editChoicesSection"></div>

                <div class="mt-2 d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" id="addMoreChoicesEdit">+ Add More Choices</button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-choice-btn" id="removeLastChoiceEdit">- Remove Last Choice</button>
                </div>

                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-warning">Update Question</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    
    <?php if (empty($questions)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> No questions available yet. Add the first question!
        </div>
    <?php else: ?>
        <div id="questionsContainer">
            <?php foreach ($questions as $index => $question): ?>
                <div class="question-card" data-id="<?= $question['Q_ID'] ?>">
                    <div class="question-header">
                        <div class="question-number"><?= $index + 1 ?></div>
                        <?php if ($role == "admin" || $role == "owner"): ?>
                            <div class="question-actions">
                                <button class="btn btn-sm btn-warning edit-question-btn"
                                        data-id="<?= $question['Q_ID'] ?>"
                                        data-text="<?= htmlspecialchars($question['Text'], ENT_QUOTES) ?>"
                                        data-type="<?= $question['Type'] ?>"
                                        data-points="<?= $question['Points'] ?>"
                                        data-choices='<?= json_encode($question['choices']) ?>'>
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger delete-question-btn"
                                        data-id="<?= $question['Q_ID'] ?>">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <span class="question-points"><?= $question['Points'] ?> points</span>
                    <div class="question-text"><?= htmlspecialchars($question['Text']) ?></div>
                    <div class="choices-container">
                        <?php foreach ($question['choices'] as $choice_index => $choice):
                            $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
                            $letter  = $letters[$choice_index] ?? chr(65 + $choice_index);
                        ?>
                            <div class="choice-item <?= $choice['Is_Correct'] ? 'correct-choice' : '' ?>">
                                <span class="choice-letter"><?= $letter ?></span>
                                <span class="choice-text"><?= htmlspecialchars($choice['Text']) ?></span>
                                <?php if ($choice['Is_Correct']): ?>
                                    <span class="badge bg-success ms-2">Correct</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>


<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="messageToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="me-auto" id="toastTitle">Notification</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const messageToast = new bootstrap.Toast(document.getElementById('messageToast'));
    function showToast(title, message, type = 'info') {
        const toastTitle   = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');
        const toastHeader  = document.querySelector('#messageToast .toast-header');
        toastHeader.className = 'toast-header';
        if (type === 'success') toastHeader.classList.add('bg-success', 'text-white');
        else if (type === 'error') toastHeader.classList.add('bg-danger', 'text-white');
        else if (type === 'warning') toastHeader.classList.add('bg-warning', 'text-dark');
        toastTitle.textContent   = title;
        toastMessage.textContent = message;
        messageToast.show();
    }

    function handleFormSubmit(form) {
        if (!form) return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('manage-questions.php?Tr_ID=<?= $Tr_ID ?>&Crs_ID=<?= $Crs_ID ?>', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('Success', data.message, 'success');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showToast('Error', data.message, 'error');
                }
            })
            .catch(err => showToast('Error', 'Network error: ' + err, 'error'));
        });
    }

    handleFormSubmit(document.getElementById('addQuestionForm'));
    handleFormSubmit(document.getElementById('editQuestionForm'));

   
    const toggleAddBtn   = document.getElementById('toggleAddCard');
    const addQuestionCard = document.getElementById('addQuestionCard');
    if (toggleAddBtn && addQuestionCard) {
        toggleAddBtn.addEventListener('click', function () {
            const hidden = addQuestionCard.classList.contains('d-none');
            if (hidden) {
                addQuestionCard.classList.remove('d-none');
                addQuestionCard.scrollIntoView({behavior:'smooth', block:'start'});
            } else {
                addQuestionCard.classList.add('d-none');
            }
        });
    }

    
    document.querySelectorAll('.delete-question-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            if (!confirm('Are you sure you want to delete this question?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_question');
            fd.append('Q_ID', id);
            fetch('manage-questions.php?Tr_ID=<?= $Tr_ID ?>&Crs_ID=<?= $Crs_ID ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('Success', data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('Error', data.message, 'error');
                }
            })
            .catch(err => showToast('Error', 'Network error: ' + err, 'error'));
        });
    });

   
    function setupChoicesLogic(sectionId, typeSelectId, addBtnId, removeBtnId, isEdit = false) {
        const letters    = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const section    = document.getElementById(sectionId);
        const typeSelect = document.getElementById(typeSelectId);
        const addBtn     = document.getElementById(addBtnId);
        const removeBtn  = document.getElementById(removeBtnId);

        function updateTrueFalseView() {
            if (!typeSelect || !section) return;
            const isTF = (typeSelect.value === 'True/False');
            const rows = section.querySelectorAll('.choice-row');
            rows.forEach((row, idx) => {
                const input = row.querySelector('.choice-input');
                const chk   = row.querySelector('.form-check-input');
                if (!input) return;
                if (isTF) {
                    if (idx > 1) { 
                        row.style.display = 'none';
                        input.value = '';
                        input.removeAttribute('required');
                        if (chk) chk.checked = false;
                    } else {
                        row.style.display = '';
                        input.setAttribute('required','required');
                    }
                } else {
                    row.style.display = '';
                    if (idx < 2) input.setAttribute('required','required');
                    else input.removeAttribute('required');
                }
            });
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', updateTrueFalseView);
        }

        if (addBtn && section) {
            addBtn.addEventListener('click', function () {
                const rows  = section.querySelectorAll('.choice-row');
                let index   = rows.length;
                const letter = letters[index] || '?';
                const div   = document.createElement('div');
                div.className = 'choice-row';

                let hidden   = '';
                if (isEdit) {
                    hidden = `<input type="hidden" name="choice_ids[${index}]" value="0">`;
                }

                div.innerHTML = `
                    <div class="input-group">
                        <span class="input-group-text">${letter}</span>
                        ${hidden}
                        <input type="text" class="form-control choice-input" name="choices[${index}]" placeholder="Enter choice text">
                        <div class="input-group-text">
                            <input type="checkbox" name="correct_choices[]" value="${index}" class="form-check-input">
                        </div>
                    </div>
                `;
                section.appendChild(div);
                updateTrueFalseView();
            });
        }

        if (removeBtn && section) {
            removeBtn.addEventListener('click', function () {
                const rows = section.querySelectorAll('.choice-row');
                if (rows.length <= 2) return; // ما ننزل عن A و B
                rows[rows.length - 1].remove();
                updateTrueFalseView();
            });
        }

        updateTrueFalseView();
    }

    setupChoicesLogic('choicesSection', 'questionType', 'addMoreChoices', 'removeLastChoice', false);

  
    const editCard          = document.getElementById('editQuestionCard');
    const editChoicesSection = document.getElementById('editChoicesSection');

    document.querySelectorAll('.edit-question-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!editCard) return;
            const qId     = this.getAttribute('data-id');
            const text    = this.getAttribute('data-text');
            const type    = this.getAttribute('data-type');
            const points  = this.getAttribute('data-points');
            const choices = JSON.parse(this.getAttribute('data-choices'));

            document.getElementById('editQId').value            = qId;
            document.getElementById('editQuestionText').value   = text;
            document.getElementById('editQuestionType').value   = type;
            document.getElementById('editQuestionPoints').value = points;

            editChoicesSection.innerHTML = '';
            const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            choices.forEach((choice, index) => {
                const div = document.createElement('div');
                div.className = 'choice-row';
                div.innerHTML = `
                    <div class="input-group">
                        <span class="input-group-text">${letters[index] || '?'}</span>
                        <input type="hidden" name="choice_ids[${index}]" value="${choice.Ch_ID}">
                        <input type="text" class="form-control choice-input" name="choices[${index}]"
                               value="${choice.Text.replace(/"/g,'&quot;')}" required>
                        <div class="input-group-text">
                            <input type="checkbox" name="correct_choices[]" value="${index}"
                                   class="form-check-input" ${choice.Is_Correct ? 'checked' : ''}>
                        </div>
                    </div>
                `;
                editChoicesSection.appendChild(div);
            });

            editCard.classList.remove('d-none');
            editCard.scrollIntoView({behavior:'smooth', block:'start'});

            setupChoicesLogic('editChoicesSection', 'editQuestionType', 'addMoreChoicesEdit', 'removeLastChoiceEdit', true);
        });
    });
});
</script>
</body>
</html>
