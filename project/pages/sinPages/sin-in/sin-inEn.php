<?php
session_start();
require "../../../config/config.php";

$flag = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

$sql = "SELECT Stud_ID, FName, Role, Password FROM student WHERE Email = '$email'";
$result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if ($password === $user['Password']) {

            $_SESSION['student_id'] = $user['Stud_ID'];
            $_SESSION['Role']       = strtolower($user['Role']);
            $_SESSION['FName']      = $user['FName'];

            header("Location: ../../mainPages/mainPages.php");
            exit;

        } else {
            $flag = 1;
        }
    } else {
        $flag = 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/stayleEn.css">
    <script src="../../../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

    <style>
       .login-bg{
        display: flex;
        justify-content: center;
        align-items: center;
       }
       
      
    </style>

</head>

<body >
    <div class="login-bg">

    <div class="login-box text-center p-4 shadow-lg rounded-4">
        <a href="../../WelcomPages/Welcome-interface-En.php">
            <img src="../../../assist/imge/logo.png" class="login-logo">
        </a>

        <h3 class="fw-bold mb-4 text-primary">Sign In</h3>

        <form method="POST" action="sin-inEn.php">

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="bi bi-envelope icon-blue"></i>
                </span>
                <input type="text" class="form-control fs-5 p-2" placeholder="Email" required name="email">
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text">
                    <i class="bi bi-lock icon-pink"></i>
                </span>
                <input type="password" class="form-control fs-5 p-2" placeholder="Password" required name="password">
            </div>

            <input class="btn btn-primary w-100 py-3 fs-5 fw-bold" type="submit" value="Login">
        </form>

        <p style="padding-top: 15px;">
            Don't have an account?
            <a href="../sin-up/sin-upEn.php" class="text-primary fw-bold">Create New Account</a>
        </p>

        <?php if ($flag == 1): ?>
            <p class="text-danger mt-2 fw-bold">Incorrect email or password.</p>
        <?php endif; ?>

    </div>
    </div>
    

</body>

</html>
