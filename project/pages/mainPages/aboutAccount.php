<?php
require "../../config/config.php";
session_start();


if (!isset($_SESSION['student_id'])) {
    header("Location: ../sinPages/sin-in/sin-inEn.php");
    exit;
}

$stud_id = $_SESSION['student_id'];
$sql = "SELECT STUDENT.*, StdPhone.Phone FROM STUDENT LEFT JOIN StdPhone ON STUDENT.Stud_ID = StdPhone.Stud_ID
        WHERE STUDENT.Stud_ID = $stud_id";

$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: url(../../assist/imge/mainback.png) no-repeat center/cover fixed;
        }

        .profile-container {
            max-width: 650px;
            margin: auto;
        }
        .breadcrumb-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(0, 0, 0, 0.55);
            padding: 10px 18px;
            border-radius: 10px;
            width: fit-content;
            margin: 20px auto 10px;
            color: white;
        }
        .breadcrumb-wrapper a {
            text-decoration: none;
            color: white;
            opacity: .8;
        }

        .breadcrumb-wrapper a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .breadcrumb-divider {
            font-size: 22px;
            opacity: .6;
        }

        .breadcrumb-current {
            color: #00bfff;
            font-weight: 700;
        }
        .header-icon {
            text-align: center;
            margin-bottom: 25px;
        }

        .header-icon i {
            font-size: 80px;
            color: #0066ff;
            padding: 18px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .profile-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            color: #003d99;
            margin-bottom: 30px;
        }

        .info-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.10);
            display: flex;
            flex-direction: column; /* هاي بتخلي ترتيب البوكس بشكل عمودي */
            gap: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 20px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .info-item:hover {
            transform: scale(1.03); /* تجعل البوكس يتحركوا عند التأشير عليهم */
            box-shadow: 0 6px 15px rgba(0, 115, 255, 0.25);
        }

        .info-item i {
            font-size: 22px;
            color: #0066ff;
            width: 30px;
        }

        .label {
            font-weight: 700;
            color: #0044aa;
        }

        .value {
            display: block;
            font-size: 17px;
            color: #444;
            margin-top: 3px;
        }

        .info-text {
            display: flex;
            flex-direction: column;
        }
    </style>
</head>

<body>

    <div class="breadcrumb-wrapper">
        <i class="fa-solid fa-circle-user" style="font-size: 22px;"></i>
        <a href="mainPages.php">Home</a>
        <span class="breadcrumb-divider">›</span>

        <span class="breadcrumb-current">Account Information</span>
    </div>

    <div class="profile-container">

        <div class="header-icon">
            <i class="fa-solid fa-user"></i>
        </div>

        <h2 class="profile-title">Account Information</h2>

        <div class="info-box">
            <div class="info-item">
                <i class="fa-solid fa-hashtag"></i>
                <div class="info-text">
                    <span class="label">Student ID:</span>
                    <span class="value"><?= $user['Stud_ID'] ?></span>
                </div>
            </div>


            <div class="info-item">
                <i class="fa-solid fa-id-card"></i>
                <div class="info-text">
                    <span class="label">First Name:</span>
                    <span class="value"><?= $user['FName'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-id-card"></i>
                <div class="info-text">
                    <span class="label">Middle Name:</span>
                    <span class="value"><?= $user['MName'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-id-card"></i>
                <div class="info-text">
                    <span class="label">Last Name:</span>
                    <span class="value"><?= $user['LName'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-envelope"></i>
                <div class="info-text">
                    <span class="label">Email:</span>
                    <span class="value"><?= $user['Email'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-calendar"></i>
                <div class="info-text">
                    <span class="label">Birthdate:</span>
                    <span class="value"><?= $user['BirthDate'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-venus-mars"></i>
                <div class="info-text">
                    <span class="label">Gender:</span>
                    <span class="value"><?= $user['Gender'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-phone"></i>
                <div class="info-text">
                    <span class="label">Phone:</span>
                    <span class="value"><?= $user['Phone'] ?></span>
                </div>
            </div>

            <div class="info-item">
                <i class="fa-solid fa-user-tag"></i>
                <div class="info-text">
                    <span class="label">Role:</span>
                    <span class="value"><?= $user['Role'] ?></span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>