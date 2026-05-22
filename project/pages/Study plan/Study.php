<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Plan</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: "El Messiri", sans-serif;
             background: url(../../assist/imge/mainback.png)  no-repeat center/cover fixed;
        }

        .breadcrumb-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(0,0,0,0.55);
            padding: 10px 18px;
            border-radius: 10px;
            width: fit-content;
            margin: 25px auto;
            color: white;
        }

        .breadcrumb-wrapper a {
            text-decoration: none;
            color: white;
            opacity: .8;
            transition: .2s;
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

        .card-custom {
            transition: .3s ease;
            border: 2px solid #028cd5;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            height: 360px;
            background: white;
        }

        .card-custom:hover {
            transform: scale(1.07);
            box-shadow: 0 10px 25px rgba(0,0,0,0.22);
        }

        .icon-style {
            font-size: 90px;
            color: #028cd5;
            margin-top: 10px;
        }

        h3 {
            color: #028cd5;
            font-weight: 700;
        }

        .btn-view {
            background: #028cd5;
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="breadcrumb-wrapper">
        <i class="bi bi-diagram-3"></i>

        <a href="../mainPages/mainPages.PHP">Home</a>
        <span class="breadcrumb-divider">›</span>

        <a href="Study.PHP">Study Plan</a>
        <span class="breadcrumb-divider">›</span>

        <span class="breadcrumb-current">Majors</span>
    </div>

    <div class="container mt-4">
        <h2 class="text-center mb-4 fw-bold" style="color:#00334e">Study Plan — Majors</h2>

        <div class="row g-4">

            <!-- CS -->
            <div class="col-lg-4 col-md-6">
                <div class="card-custom">
                    <i class="bi bi-pc-display icon-style"></i>
                    <h3>Computer Science & Data Science</h3>
                    <p class="text-muted">Full study plan for the Computer Science major.</p>
                    <a href="cs-data-plans.PHP" class="btn btn-view mt-2">View</a>

                </div>
            </div>

            
            <div class="col-lg-4 col-md-6">
                <div class="card-custom">
                    <i class="bi bi-cpu icon-style"></i>
                    <h3>Artificial Intelligence</h3>
                    <p class="text-muted">Study plan for  Artificial Intelligence.</p>
                   <a href="ai-plan.PHP"class="btn btn-view mt-2">View</a>
   


                </div>
            </div>

            <!-- Information Systems -->
            <div class="col-lg-4 col-md-6">
                <div class="card-custom">
                    <i class="bi bi-database icon-style"></i>
                    <h3>Information Systems</h3>
                    <p class="text-muted">Complete academic roadmap for Information Systems.</p>
                   <a href="inf-plan.PHP"class="btn btn-view mt-2">View</a>

                </div>
            </div>

        </div>
    </div>

</body>
</html>
