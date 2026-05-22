<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['Role']) || ($_SESSION['Role'] != 'admin' && $_SESSION['Role'] != 'owner')) {
    header("Location: ../login.php");
    exit();
}


$stmt = $conn->prepare("SELECT Crs_ID, Name, Description FROM COURSE ORDER BY Crs_ID DESC");
$stmt->execute();
$result = $stmt->get_result();
$dynamic_courses = [];
while($row = $result->fetch_assoc()){
    $dynamic_courses[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/manageCourses.css">
    
    
</head>
<body>
    <a href="courses.php" class="btn btn-outline-light back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    
    <div class="container mt-5">
        <h2 class="mb-4 text-center"> Course Management</h2>
        
        <?php if (empty($dynamic_courses)): ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> No courses found.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dynamic_courses as $course): ?>
                        <tr>
                            <td><?php echo $course['Crs_ID']; ?></td>
                            <td><strong><?php echo htmlspecialchars($course['Name']); ?></strong></td>
                            <td><?php echo !empty($course['Description']) ? htmlspecialchars($course['Description']) : '<span class="text-muted">-</span>'; ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="editCourse.php?Crs_ID=<?php echo $course['Crs_ID']; ?>" 
                                       class="btn btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="#" class="btn btn-danger delete-btn"
                                       data-id="<?php echo $course['Crs_ID']; ?>"
                                       data-name="<?php echo htmlspecialchars($course['Name']); ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <div class="mt-4 text-center">
            <a href="courses.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back to Courses
            </a>
            <a href="addCourse.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add Course
            </a>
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
                    <p>Delete <strong id="courseName"></strong>?</p>
                    <p class="text-danger">All related data will be removed.</p>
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
            const deleteBtns = document.querySelectorAll('.delete-btn');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const courseNameElement = document.getElementById('courseName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            
            deleteBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const courseId = this.getAttribute('data-id');
                    const courseName = this.getAttribute('data-name');
                    
                    courseNameElement.textContent = courseName;
                    confirmDeleteBtn.href = `deleteCourse.php?Crs_ID=${courseId}`;
                    
                    deleteModal.show();
                });
            });
        });
    </script>
</body>
</html>