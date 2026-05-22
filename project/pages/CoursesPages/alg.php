<?php
session_start();
$role = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algorithms</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
      
        .about-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 20px;
        }
        
        .about-overlay.active {
            display: flex;
        }
        
        .about-card {
            background: white;
            border-radius: 15px;
            max-width: 700px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .about-header {
            background: linear-gradient(90deg, #00334e, #005b8f);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .about-title {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px;
        }
        
        .about-body {
            padding: 25px;
        }
        
        .course-desc {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #0d6efd;
            margin-bottom: 20px;
        }
        
        .points-list {
            list-style: none;
            padding: 0;
        }
        
        .points-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .points-list li i {
            color: #28a745;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        
        .info-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-weight: 600;
            color: #00334e;
        }
        
        .about-footer {
            padding: 15px 25px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            text-align: right;
        }
        
        .close-action {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 25px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .close-action:hover {
            background: #5a6268;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark px-4">
        <a class="navbar-brand fw-bold text-white">📐 Algorithms</a>
    </nav>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb px-3 py-2 rounded-3" style="background: rgba(0, 51, 78, 0.8);">
                <li class="breadcrumb-item">
                    <a href="../mainPages/mainPages.PHP" class="text-white text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="courses.PHP" class="text-white text-decoration-none">Courses</a>
                </li>
                <li class="breadcrumb-item active" style="color:#4dc8ff;">Algorithms</li>
            </ol>
        </nav>

        <h2 class="header-title text-center mb-4">📂 Course Resources</h2>

        <div class="row g-4 justify-content-center">
            <!-- Lectures -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-easel icon-style"></i>
                    <h5>Lectures</h5>
                    <p class="text-muted">View lecture materials.</p>
                    <a href="algo-lectures.PHP" class="btn btn-primary fw-bold">Open</a>
                </div>
            </div>

            <!-- Exercises -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-pencil-square icon-style"></i>
                    <h5>Exercises</h5>
                    <p class="text-muted">Practice exercises.</p>
                    <a href="manage-exercises.php" class="btn btn-primary fw-bold">Open</a>
                </div>
            </div>

            <!-- Slides -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-collection-play icon-style"></i>
                    <h5>Slides</h5>
                    <p class="text-muted">Presentation slides.</p>
                    <a href="https://drive.google.com/drive/folders/10_hxBAFp4_gGQMmScQ3umtnNAlBOydtj"
                        class="btn btn-primary fw-bold">Open</a>
                </div>
            </div>

            <!-- Books -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-book icon-style"></i>
                    <h5>Books</h5>
                    <p class="text-muted">Course books.</p>
                    <a href="https://books.google.ps/books?id=i-bUBQAAQBAJ&printsec=frontcover&redir_esc=y#v=onepage&q&f=false"
                        class="btn btn-primary fw-bold" target="_blank">Open</a>
                </div>
            </div>

            <!-- Summaries -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-journal-text icon-style"></i>
                    <h5>Summaries</h5>
                    <p class="text-muted">Chapter summaries & notes.</p>
                    <a href="https://drive.google.com/drive/folders/1_h-J1xMdUubHKc3F8qWLRRznRiSCHxG-?fbclid=IwY2xjawOjuCNleHRuA2FlbQIxMABicmlkETFRcVltWVIwRlZ6NGRTaGVGc3J0YwZhcHBfaWQQMjIyMDM5MTc4ODIwMDg5MgABHsd7VP3udlqalu6aPoXOf2da1gjqXlAIk1PVr7FGAa4PytsiIy0L6eHlltNu_aem_lno-UpRPCiWLJUm052taqg"
                        class="btn btn-primary fw-bold">Open</a>
                </div>
            </div>

            <!-- About the Course -->
            <div class="col-md-3">
                <div class="card-custom">
                    <i class="bi bi-info-circle icon-style"></i>
                    <h5>About the Course</h5>
                    <p class="text-muted">Course description.</p>
                    <button class="btn btn-primary fw-bold" id="showAbout">Open</button>
                </div>
            </div>
        </div>
    </div>

 
    <div class="about-overlay" id="aboutOverlay">
        <div class="about-card">
            <div class="about-header">
                <h2 class="about-title">
                    <i class="bi bi-diagram-3"></i>
                    Algorithms Course
                </h2>
                <button class="close-btn" id="closeBtn">&times;</button>
            </div>
            
            <div class="about-body">
                <div class="course-desc">
                    This course introduces the basic concepts of algorithms and data structures.
                    You will learn how to design, analyze, and implement efficient algorithms
                    for problems such as searching, sorting, recursion, and graph processing.
                </div>
                
                <h5><i class="bi bi-journal-text"></i> What You Will Learn</h5>
                <ul class="points-list">
                    <li><i class="bi bi-check-circle"></i> Understand time and space complexity (Big-O notation)</li>
                    <li><i class="bi bi-check-circle"></i> Compare different sorting and searching algorithms</li>
                    <li><i class="bi bi-check-circle"></i> Use basic data structures: arrays, lists, stacks, queues</li>
                    <li><i class="bi bi-check-circle"></i> Apply recursion and divide-and-conquer techniques</li>
                    <li><i class="bi bi-check-circle"></i> Work with graph algorithms (BFS / DFS)</li>
                </ul>
                
               
            
            <div class="about-footer">
                <button class="close-action" id="closeAction">Close</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        var showBtn = document.getElementById('showAbout');
        var overlay = document.getElementById('aboutOverlay');
        var closeBtn = document.getElementById('closeBtn');
        var closeAction = document.getElementById('closeAction');
        
        showBtn.addEventListener('click', () => overlay.classList.add('active'));
        closeBtn.addEventListener('click', () => overlay.classList.remove('active'));
        closeAction.addEventListener('click', () => overlay.classList.remove('active'));
        
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('active');
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && overlay.classList.contains('active')) {
                overlay.classList.remove('active');
            }
        });
    </script>
</body>
</html>