<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../sinPages/sin-in/sin-inEn.php");
    exit;
}
$role = strtolower($_SESSION['Role'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: "El Messiri", sans-serif;
            background: url(../../assist/imge/mainback.png) no-repeat center/cover fixed;
        }
        .navbar { background: #028cd5; }
        .breadcrumb-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(0, 0, 0, 0.55);
            padding: 10px 18px;
            border-radius: 10px;
            width: fit-content;
            margin: 25px auto;
            backdrop-filter: blur(4px);
            color: white;
        }
        .breadcrumb-wrapper i { font-size: 20px; opacity: 0.8; }
        .breadcrumb-wrapper a { text-decoration: none; color: white; opacity: 0.8; transition: 0.2s; }
        .breadcrumb-wrapper a:hover { opacity: 1; text-decoration: underline; }
        .breadcrumb-divider { font-size: 22px; opacity: 0.6; margin: 0 3px; }
        .breadcrumb-current { color: #00bfff; font-weight: 700; }

        .card-custom {
            transition: .35s ease;
            border: 2px solid #028cd5;
            border-radius: 18px;
            height: 380px;
            background: rgba(255, 255, 255, 0.88);
        }
        .card-custom:hover {
            transform: scale(1.07);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.22);
        }
        .icon-style {
            font-size: 90px;
            color: #028cd5;
            margin-top: 20px;
        }
        .card-custom .card-body h5 { font-weight: 700; color: #028cd5; }
        .header-title {
            font-size: 28px;
            font-weight: 700;
            margin-top: 25px;
            color: #00334e;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark px-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white">📚 College of Information Technology & Artificial Intelligence Library</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item mx-2"><a class="nav-link active fw-bold" href="#">Home</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="../CoursesPages/courses.PHP">Courses</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="../Study plan/Study.PHP">Study Plan</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="about.PHP">About Project</a></li>
                </ul>
                <div class="d-flex">
                    <a href="../WelcomPages/Welcome-interface-En.PHP" class="btn btn-light fw-bold">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="breadcrumb-wrapper">
        <i class="bi bi-people"></i>
        <a href="mainPages.PHP">Home</a>
        <span class="breadcrumb-divider">›</span>
        <span class="breadcrumb-current">Main Sections</span>
    </div>

    <div class="container">
        <h2 class="header-title text-center mb-4">🔷 Welcome to the library at the College of Information Technology and AI</h2>

        <div class="row g-4 cards-container">

            <div class="col-lg-4 col-md-6">
                <div class="card card-custom text-center p-3">
                    <i class="bi bi-journal-code icon-style"></i>
                    <div class="card-body">
                        <h5>Courses</h5>
                        <p class="text-muted">Browse programming, networks, and cybersecurity courses.</p>
                        <a href="../CoursesPages/courses.PHP" class="btn btn-primary px-4 fw-bold">View</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card card-custom text-center p-3">
                    <i class="bi bi-diagram-3 icon-style"></i>
                    <div class="card-body">
                        <h5>Study Plan</h5>
                        <p class="text-muted">All academic requirements organized clearly.</p>
                        <a href="../Study plan/Study.PHP" class="btn btn-primary px-4 fw-bold">View</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card card-custom text-center p-3">
                    <i class="bi bi-person-circle icon-style"></i>
                    <div class="card-body">
                        <h5>About Account</h5>
                        <p class="text-muted">Learn about your account.</p>
                        <a href="aboutAccount.php" class="btn btn-primary px-4 fw-bold">View</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card card-custom text-center p-3">
                    <i class="bi bi-info-circle-fill icon-style"></i>
                    <div class="card-body">
                        <h5>About Project</h5>
                        <p class="text-muted">Learn more about the IT faculty and services.</p>
                        <a href="about.PHP" class="btn btn-primary px-4 fw-bold">View</a>
                    </div>
                </div>
            </div>

            <?php if ($role === 'owner'): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom text-center p-3">
                    <i class="bi bi-person-plus-fill icon-style"></i>
                    <div class="card-body">
                        <h5>Ranks and Research</h5>
                        <p class="text-muted">Add a new role and search about the student.</p>
                        <a href="../addAdmin/addAdmin.php" class="btn btn-primary px-4 fw-bold">Add</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>
