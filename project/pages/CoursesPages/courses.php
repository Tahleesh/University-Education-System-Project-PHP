<?php
session_start();
require "../../config/config.php";

$role = $_SESSION['Role'] ?? "";
$Stud_ID = $_SESSION['Stud_ID'] ?? 0;

$stmt = $conn->prepare("SELECT Crs_ID, Name, Description FROM COURSE ORDER BY Crs_ID ASC");
$stmt->execute();
$result = $stmt->get_result();
$courses = [];
while($row = $result->fetch_assoc()){
    $courses[] = $row;
}
$stmt->close();

$static_courses = [
    "Algorithms" => "alg.PHP",
    "Introduction to Information Technology" => "it.PHP",
    "Problem Solving Fundamentals" => "ps.PHP",
    "Computer Programming 2" => "cp2.PHP",
    "Object-Oriented Programming (OOP)" => "oop.PHP",
    "Linear Algebra" => "la.PHP",
    "Data Structures" => "ds.PHP",
    "Advanced Programming" => "advp.PHP",
    "Digital Circuits Design" => "digitaldesign.PHP",
    "Web Applications Programming 1" => "web1.PHP",
    "Computer Programming 1" => "cp1.PHP",
    "Computer Architecture" => "ca.PHP",
    "Database Systems" => "db.PHP"
];

$all_courses = [];

foreach ($courses as $course) {
    $all_courses[] = [
        'type' => 'dynamic',
        'title' => $course['Name'],
        'description' => $course['Description'],
        'id' => $course['Crs_ID']
    ];
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .add-btn {
            position: fixed;
            top: 20px;
            right: 30px;
            z-index: 1000;
        }
        .admin-controls {
            background: rgba(0, 51, 78, 0.9);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark px-4" style="background: rgba(0, 51, 78, 0.9);">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white">📚 College of Information Technology & AI Library</a>
            
            <?php if($role == "admin" || $role == "owner"): ?>
                <a href="addCourse.php" class="btn btn-success fw-bold">
                    <i class="bi bi-plus-circle"></i> Add Course
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container mt-5">

        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb px-3 py-2 rounded-3" style="background: rgba(0, 51, 78, 0.8);">
                <li class="breadcrumb-item text-white">
                    <i class="bi bi-people-fill me-1"></i>
                    <a href="../mainPages/mainPages.PHP" class="text-white text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page" style="color:#4dc8ff;">Courses</li>
            </ol>
        </nav>

        <h2 class="header-title text-center mb-4">📘 Available Courses</h2>

        <?php if($role == "admin" || $role == "owner"): ?>
            <div class="admin-controls text-center">
                <h5 class="text-white mb-3"><i class="bi bi-gear-fill"></i> Admin Panel</h5>
                <div class="d-flex justify-content-center gap-3">
                    <a href="addCourse.php" class="btn btn-success fw-bold">
                        <i class="bi bi-plus-circle"></i> Add Course
                    </a>
                    <a href="manageCourses.php" class="btn btn-warning fw-bold text-dark">
                        <i class="bi bi-pencil-square"></i> Manage Courses
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4" id="courses-container">
            <?php if (empty($all_courses)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> No courses available. Add your first course!
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($all_courses as $index => $course): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card card-custom text-center p-3">
                            <i class="bi bi-journal-bookmark icon-style"></i>
                            
                            <div class="card-body">
                                <h5 class="card-title"><?php echo($course['title']); ?></h5>
                                
                                <p class="text-muted"><?php echo ($course['description'] ?? 'No description'); ?></p>
                                
                                <?php 
                                $is_static = false;
                                $static_link = '';
                                foreach ($static_courses as $static_title => $static_link_value) {
                                    if (strtolower($static_title) === strtolower($course['title'])) {
                                        $is_static = true;
                                        $static_link = $static_link_value;
                                        break;
                                    }
                                }
                                ?>
                                
                                <?php if($is_static): ?>
                                    <a href="<?php echo ($static_link); ?>" class="btn btn-primary px-4 fw-bold">
                                        View Course
                                    </a>
                                <?php else: ?>
                                    <a href="algo-lectures.php?Crs_ID=<?php echo $course['id']; ?>" class="btn btn-primary px-4 fw-bold">
                                        View Lectures
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($role == "admin" || $role == "owner"): ?>
                                    <div class="mt-2">
                                        <a href="editCourse.php?Crs_ID=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-danger delete-course-btn"
                                           data-id="<?php echo $course['id']; ?>"
                                           data-name="<?php echo ($course['title']); ?>">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="courseName"></strong>?</p>
                    <p class="text-danger">This action cannot be undone!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var deleteBtns = document.querySelectorAll('.delete-course-btn');
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            var courseNameElement = document.getElementById('courseName');
            var confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            
            deleteBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    var courseId = this.getAttribute('data-id');
                    var courseName = this.getAttribute('data-name');
                    
                    courseNameElement.textContent = courseName;
                    confirmDeleteBtn.href = `deleteCourse.php?Crs_ID=${courseId}`;
                    
                    deleteModal.show();
                });
            });
        });
    </script>
</body>
</html>
