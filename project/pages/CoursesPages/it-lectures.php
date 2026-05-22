
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction to IT - Lectures</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark px-4">
        <a class="navbar-brand fw-bold text-white">
            💡 Introduction to IT — Lectures
        </a>
    </nav>

    <div class="container mt-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb px-3 py-2 rounded-3" style="background: rgba(0, 51, 78, 0.8);">
                <li class="breadcrumb-item">
                    <a href="../mainPages/mainPages.PHP" class="text-white text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="courses.PHP" class="text-white text-decoration-none">Courses</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="it.PHP" class="text-white text-decoration-none">IT</a>
                </li>
                <li class="breadcrumb-item active" style="color:#4dc8ff;">Lectures</li>
            </ol>
        </nav>

        <h2 class="header-title text-center mb-4">Choose a Lecture</h2>

        <!-- 10 Lectures -->
        <div class="row g-4">

            <!-- Repeat for 10 lectures -->
            <script>
                for(let i = 1; i <= 10; i++) {
                    document.write(`
                        <div class="col-lg-4 col-md-6">
                            <div class="card-custom">
                                <i class="bi bi-play-circle icon-style"></i>
                                <h5 class="mt-3">Lecture ${i}</h5>
                                <a href="#" class="btn btn-primary fw-bold mt-2">Open</a>
                            </div>
                        </div>
                    `);
                }
            </script>

        </div>
    </div>

</body>
</html>
