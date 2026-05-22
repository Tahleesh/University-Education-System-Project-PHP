<?php
require "../../config/config.php";

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $text   = trim($_POST["question_text"]);
    $type   = trim($_POST["question_type"]);
    $points = intval($_POST["points"]);

    $sql = "INSERT INTO QUESTION (Text, Type, Points)
            VALUES ('$text', '$type', $points)";

    if ($conn->query($sql)) {

        $question_id = $conn->insert_id;

        if (isset($_POST["choices"])) {
            foreach ($_POST["choices"] as $index => $choiceText) {

                $choiceText = trim($choiceText);
                $isCorrect = isset($_POST["correct"][$index]) ? 1 : 0;

                $sql2 = "INSERT INTO CHOICE (Q_ID, Text, Is_Correct)
                         VALUES ($question_id, '$choiceText', $isCorrect)";
                
                $conn->query($sql2);
            }
        }

        $success = "Question added successfully!";

    } else {
        $error = "Error while saving question!";
    }
}
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Question</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        body{ background-color:#f0f0f0; }
        #formBox {
            margin-top: 50px;
            padding: 20px;
            border-radius: 10px;
            background:white;
            box-shadow: 0 0 10px gray;
        }
    </style>

   <script>
    var choiceCount = 1;

    function addChoice() {
        var container = document.getElementById("choices_container");

        var div = document.createElement("div");
        div.classList.add("mb-2");

        div.innerHTML = `
            <input type="text" class="form-control mb-1" 
                name="choices[` + choiceCount + `]" placeholder="Choice text" required>

            <label class="form-check-label">
                <input type="checkbox" class="form-check-input" 
                    name="correct[` + choiceCount + `]"> Correct Answer
            </label>

            <hr>
        `;

        container.appendChild(div);
        choiceCount++;
    }
</script>


</head>

<body>

<div class="container col-md-6" id="formBox">

    <h3 class="text-center">Add Question</h3>
    <hr>

    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Question Text</label>
        <input type="text" name="question_text" class="form-control" required>

        <label class="mt-2">Question Type</label>
        <select name="question_type" class="form-control" required>
            <option value="MCQ">Multiple Choice</option>
            <option value="TrueFalse">True / False</option>
        </select>

        <label class="mt-2">Points</label>
        <input type="number" name="points" class="form-control" required>

        <hr>

        <h5>Choices</h5>
        <div id="choices_container">
            <!-- First choice default -->
            <div class="mb-2">
                <input type="text" class="form-control mb-1" name="choices[0]" placeholder="Choice text" required>
                <label>
                    <input type="checkbox" class="form-check-input" name="correct[0]"> Correct Answer
                </label>
                <hr>
            </div>
        </div>

        <button type="button" onclick="addChoice()" class="btn btn-secondary mt-2">Add Choice</button>
        <br><br>

        <input type="submit" class="btn btn-primary" value="Save Question">
    </form>

</div>

</body>
</html>
