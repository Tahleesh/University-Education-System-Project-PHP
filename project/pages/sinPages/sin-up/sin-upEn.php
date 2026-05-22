<?php
require "../../../config/config.php";


$flag = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fname    = $_POST['fname'];
    $mname    = $_POST['mname'];
    $lname    = $_POST['lname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $phone    = $_POST['phone'];
    $birth    = $_POST['birthdate'];
    $gender   = $_POST['gender'];

    $faculty = "IT";
    $role = "NormalStudent";

    $sql1 = "INSERT INTO STUDENT (FName, MName, LName, BirthDate, Gender, Email, Password, Faculty, Role)
             VALUES ('$fname', '$mname', '$lname', '$birth', '$gender', '$email', '$password', '$faculty', '$role')";

    if ($conn->query($sql1) === TRUE) {

        $stud_id = $conn->insert_id;

        $sql2 = "INSERT INTO StdPhone (Stud_ID, Phone)
                 VALUES ($stud_id, '$phone')";

        $conn->query($sql2);

        header("Location:../sin-in/sin-inEn.php");
        exit;

    } else {
        $flag = 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <link rel="stylesheet" href="../../../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styleEn.css">

    

</head>

<body class="signup-bg d-flex justify-content-center align-items-center">

    <div class="signup-box shadow-lg rounded-4 text-center p-4">

        <a href="../../WelcomPages/Welcome-interface-En.php">
            <img src="../../../assist/imge/logo.png" class="signup-logo">
        </a>

        <h2 class="mb-4 text-primary fw-bold">Create Account</h2>

        <form method="POST">

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-person icon-purple"></i></span>
                <input name="fname" type="text" class="form-control p-2 fs-5" required placeholder="First Name">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-person icon-purple"></i></span>
                <input name="mname" type="text" class="form-control p-2 fs-5" required placeholder="Middle Name">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-person icon-purple"></i></span>
                <input name="lname" type="text" class="form-control p-2 fs-5" required placeholder="Last Name">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-envelope icon-blue"></i></span>
                <input name="email" type="email" class="form-control p-2 fs-5" required placeholder="Email">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-lock icon-pink"></i></span>
                <input name="password" type="password" class="form-control p-2 fs-5" required placeholder="Password">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-telephone icon-green"></i></span>
                <input name="phone" type="text" class="form-control p-2 fs-5" required placeholder="Phone Number">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text fs-5"><i class="bi bi-calendar-event icon-blue"></i></span>
                <input name="birthdate" type="date" class="form-control p-2 fs-5" required>
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text fs-5"><i class="bi bi-gender-ambiguous icon-pink"></i></span>
                <select name="gender" class="form-select p-2 fs-5" required>
                <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <button class="btn btn-primary w-100 py-3 fs-5 fw-bold">Sign Up</button>

        </form>

        <?php if ($flag == 1): ?>
            <p class="text-danger mt-3 fw-bold">An error occurred. Please try again.</p>
        <?php endif; ?>

    </div>

   <script>
document.querySelector("form").addEventListener("submit", function(e) {
    
    var email = document.querySelector("input[name='email']").value;
    
    //  تحقق من وجود @ وجزأين مش فارغات
    var parts = email.split("@");
    if (parts.length != 2 || parts[0] == "" || parts[1] == "") {
        e.preventDefault();
        alert("Invalid Email: Missing @ or username");
        return false;
    }
    
    //  تحقق من وجود . وجزأين مش فارغات  
    var domainParts = parts[1].split(".");
    if (domainParts.length < 2 || domainParts[0] == "" || domainParts[1] == "") {
        e.preventDefault();
        alert("Invalid Email: Missing dot or domain");
        return false;
    }
    
    return true;
});
</script>

</body>

</html>