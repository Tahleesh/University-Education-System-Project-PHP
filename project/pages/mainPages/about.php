
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Project</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: "El Messiri", sans-serif;
            background: url(../../assist/imge/mainback.png) no-repeat center/cover fixed;
        }

        .navbar {
            background: #028cd5;
        }

        .page-title {
            font-size: 30px;
            font-weight: 700;
            color: #00334e;
        }

        .breadcrumb-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(0,0,0,0.55);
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
        .breadcrumb-current {
            color: #00bfff;
            font-weight: 700;
        }
        .about-card {
            background: rgba(255,255,255,0.92);
            border-radius: 20px;
            padding: 25px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
            border: 2px solid #028cd5;
        }
        .about-icon {
            font-size: 40px;
            color: #028cd5;
        }

        .about-card h3 {
            color: #028cd5;
            font-weight: 700;
        }

        .about-card p {
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #00334e;
            margin-top: 35px;
            margin-bottom: 15px;
            text-align: center;
        }

        .member-card {
            background: rgba(255,255,255,0.94);
            border-radius: 18px;
            padding: 18px;
            text-align: center;
            border: 2px solid #028cd5;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .member-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 14px 30px rgba(0,0,0,0.25);
        }

        .member-icon {
            font-size: 45px;
            color: #028cd5;
            margin-bottom: 10px;
        }

        .member-name {
            font-weight: 700;
            color: #00334e;
            font-size: 18px;
        }

        .member-role {
            color: #028cd5;
            font-size: 14px;
            font-weight: 600;
            margin-top: 5px;
        }

        .team {
           background: rgba(255,255,255,0.92);
            border-radius: 20px;
            padding: 25px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
            border: 2px solid #028cd5;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark px-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white">
                📚 College of Information Technology & AI Library
            </a>
        </div>
    </nav>

    <div class="breadcrumb-wrapper">
        <i class="bi bi-building"></i>

        <a href="../mainPages/mainPages.PHP">Home</a>
        <span class="breadcrumb-divider">›</span>

        <span class="breadcrumb-current">About Project</span>
    </div>

    <div class="container my-3">

        <h2 class="page-title text-center mb-4">About the Project</h2>

        <!-- MAIN ABOUT CARD -->
        <div class="about-card mb-4">
            <div class="d-flex align-items-start gap-3 mb-2">
                <i class="bi bi-info-circle about-icon"></i>
                <div>
                    <h3>Project Overview</h3>
                    <p>
                        This website is a digital library for the Faculty of Information Technology & Artificial Intelligence.
                        It aims to provide students with a central place to access course materials, summaries, study plans,
                        and department information in a simple and organized way.
                    </p>
                </div>
            </div>

            <hr>

            <div class="row gy-3">
                <div class="col-md-6">
                    <h5 class="fw-bold text-primary">Main Goals</h5>
                    <ul class="mb-0">
                        <li>Collect all course resources (lectures, exercises, slides, books) in one place.</li>
                        <li>Provide clear study plans for different majors in the faculty.</li>
                        <li>Help students easily navigate between courses and resources.</li>
                        <li>Offer a clean, modern interface that matches the faculty identity.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold text-primary">Main Sections</h5>
                    <ul class="mb-0">
                        <li><strong>Courses:</strong> list of IT, CS, AI, and related courses with resources.</li>
                        <li><strong>Study Plan:</strong> detailed academic plans for each major.</li>
                        <li><strong>Course Resources:</strong> lectures, exercises, slides, and books for each course.</li>
                        <li><strong>About Project:</strong> description of the project and team members.</li>
                    </ul>
                </div>
            </div>
        </div>

      <!-- TEAM SECTION -->
       <div class="team"> 
<h3 class="section-title">
    <i class="bi bi-people-fill me-2"></i>Project Team
</h3>

<p class="text-center text-muted mb-4">
    This project was developed by students from the Faculty of Information Technology & AI.
</p>

<div class="row g-4 justify-content-center">

    <!-- MEMBER 1 -->
    <div class="col-md-4 col-lg-3">
        <div class="member-card">
            <i class="bi bi-person-badge member-icon"></i>
            <div class="member-name">Ahmad Alawneh</div>
            <div class="member-id">ID: 202311704</div>
            <div class="member-role">CS-DS</div>
        </div>
    </div>

    <!-- MEMBER 2 -->
    <div class="col-md-4 col-lg-3">
        <div class="member-card">
            <i class="bi bi-person-badge member-icon"></i>
            <div class="member-name">Noor al-deen Qballa</div>
            <div class="member-id">ID: 202310975</div>
            <div class="member-role">CS</div>
        </div>
    </div>

    <!-- MEMBER 3 -->
    <div class="col-md-4 col-lg-3">
        <div class="member-card">
            <i class="bi bi-person-badge member-icon"></i>
            <div class="member-name">Abd Al-aziz Abobabaker</div>
            <div class="member-id">ID: 202312750</div>
            <div class="member-role">CS-DS</div>
        </div>
    </div>

    <!-- MEMBER 4 -->
    <div class="col-md-4 col-lg-3">
        <div class="member-card">
            <i class="bi bi-person-badge member-icon"></i>
            <div class="member-name">Ahmed Tahleesh</div>
            <div class="member-id">ID: 202310711</div>
            <div class="member-role">CS</div>
        </div>
    </div>

    <!-- MEMBER 5 -->
    <div class="col-md-4 col-lg-3">
        <div class="member-card">
            <i class="bi bi-person-badge member-icon"></i>
            <div class="member-name">Zaid Al-atrash</div>
            <div class="member-id">ID: 202312508</div>
            <div class="member-role">CS</div>
        </div>
    </div>
</div>
</div>


    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
