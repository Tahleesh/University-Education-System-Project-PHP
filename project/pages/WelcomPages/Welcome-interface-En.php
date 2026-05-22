<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: "El Messiri", sans-serif;
            background: url(../../assist/imge/cover.png) no-repeat center/cover fixed;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark px-4" style="background:#028cd5;">
        <div class="container-fluid">

            <a class="navbar-brand fw-bold text-white">
                📚 Library of the Faculty of Information Technology & AI
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">

                <ul class="navbar-nav ms-auto d-flex align-items-center">

                    <li class="nav-item mx-2">
                        <a class="btn btn-light fw-bold" href="../sinPages/sin-in/sin-inEn.php">Sign In</a>
                    </li>

                    <li class="nav-item mx-2">
                        <a class="btn btn-outline-light fw-bold" href="../sinPages/sin-up/sin-upEn.PHP">Sign Up</a>
                    </li>

                   

                </ul>

            </div>
        </div>
    </nav>


    <!-- WELCOME CONTENT -->
    <div class="container d-flex justify-content-center align-items-center text-center" style="height:80vh;">
        <div class="col-lg-7 col-md-9 col-sm-11 bg-white bg-opacity-75 p-4 rounded-4 shadow-lg">
            <h2 class="fw-bold mb-3 text-primary">Welcome to the Library</h2>
            <p class="mb-4 fs-5">
                Explore hundreds of books, resources and references in programming, AI, cybersecurity, networking and more.
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="../sinPages/sin-in/sin-inEn.php" class="btn btn-primary px-4 py-2 fw-bold">Sign In</a>
                <a href="../sinPages/sin-up/sin-upEn.php" class="btn btn-outline-primary px-4 py-2 fw-bold">Create Account</a>
            </div>
        </div>
    </div>

    <script src="../../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
