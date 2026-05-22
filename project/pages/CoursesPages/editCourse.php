<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['Role']) || ($_SESSION['Role'] != 'admin' && $_SESSION['Role'] != 'owner')) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['Crs_ID']) || empty($_GET['Crs_ID'])) {
    header("Location: courses.php");
    exit();
}

$Crs_ID = intval($_GET['Crs_ID']);
$message = '';

// جلب معلومات الكورس
$result = $conn->query("SELECT Name, Description FROM COURSE WHERE Crs_ID = $Crs_ID");
$course = $result->fetch_assoc();

if (!$course) {
    header("Location: courses.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (!empty($name)) {
        $sql = "UPDATE COURSE SET Name = '$name', Description = '$description' WHERE Crs_ID = $Crs_ID";
        
        if ($conn->query($sql)) {
            $message = '<div class="alert alert-success">Course updated!</div>';
            $course['Name'] = $name;
            $course['Description'] = $description;
        } else {
            $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Course name required</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Course</h2>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Course Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?php echo htmlspecialchars($course['Name']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" 
                          rows="4"><?php echo htmlspecialchars($course['Description']); ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update
                </button>
                <a href="courses.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
                <a href="#" class="btn btn-danger ms-auto delete-btn"
                   data-id="<?php echo $Crs_ID; ?>"
                   data-name="<?php echo htmlspecialchars($course['Name']); ?>">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
        </form>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Delete <strong id="courseName"></strong>?</p>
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
            const deleteBtn = document.querySelector('.delete-btn');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const courseNameElement = document.getElementById('courseName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const courseId = this.getAttribute('data-id');
                    const courseName = this.getAttribute('data-name');
                    
                    courseNameElement.textContent = courseName;
                    confirmDeleteBtn.href = `deleteCourse.php?Crs_ID=${courseId}`;
                    
                    deleteModal.show();
                });
            }
        });
    </script>
</body>
</html>