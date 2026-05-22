<?php
session_start();
require "../../config/config.php";

$role = $_SESSION['Role'] ?? "";
$Stud_ID = $_SESSION['student_id'] ?? 0;
$Crs_ID = intval($_GET['Crs_ID'] ?? 1);

//  Get Course Name
$course_sql = "SELECT Name FROM COURSE WHERE Crs_ID = $Crs_ID";
$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();
$course_name = $course['Name'] ?? "Course Lectures";


//  Get Lectures
$sql = "SELECT Mat_ID, Link FROM MATERIAL WHERE Crs_ID = $Crs_ID ORDER BY Mat_ID ASC";
$result = $conn->query($sql);
$lectures = [];

while ($row = $result->fetch_assoc()) {
    $lectures[] = $row;
}


//  POST Requests (Add, Edit, Delete)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $response = ['success' => false, 'message' => ''];

    if ($role != "admin" && $role != "owner") {
        $response['message'] = 'Unauthorized access';
        echo json_encode($response);
        exit();
    }

    switch ($action) {

        case 'add':
            $link = trim($_POST['link'] ?? '');

            if (!empty($link)) {
                if (!preg_match('/^https?:\/\//', $link)) {
                    $link = 'https://' . $link;
                }

                $link = $conn->real_escape_string($link);

                $sql = "INSERT INTO MATERIAL (Link, Crs_ID, Added_By)
                        VALUES ('$link', $Crs_ID, $Stud_ID)";

                if ($conn->query($sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Lecture added successfully!';
                    $response['new_id'] = $conn->insert_id;
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }

            } else {
                $response['message'] = 'Lecture link is required!';
            }
            break;

        case 'edit':
            $Mat_ID = intval($_POST['Mat_ID'] ?? 0);
            $link = trim($_POST['link'] ?? '');

            if ($Mat_ID > 0 && !empty($link)) {

                if (!preg_match('/^https?:\/\//', $link)) {
                    $link = 'https://' . $link;
                }

                $link = $conn->real_escape_string($link);

                $sql = "UPDATE MATERIAL SET Link = '$link' WHERE Mat_ID = $Mat_ID";

                if ($conn->query($sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Lecture updated successfully!';
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }

            } else {
                $response['message'] = 'Invalid data provided';
            }
            break;

            $Mat_ID = intval($_POST['Mat_ID'] ?? 0);

            if ($Mat_ID > 0) {

                $sql = "DELETE FROM MATERIAL WHERE Mat_ID = $Mat_ID";

                if ($conn->query($sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Lecture deleted successfully!';
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }

            } else {
                $response['message'] = 'Invalid lecture ID';
            }
            break;
        default:
            $response['message'] = 'Invalid action';
    }
    echo json_encode($response);
    exit();
}
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course_name); ?> - Lectures</title>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
.container {
    background: none !important;
}

.card-custom {
    background: #ffffff !important;
    border-radius: 15px !important;
    border: 1px solid rgba(255,255,255,0.3) !important;
    box-shadow: 0 0 15px rgba(0,0,0,0.1) !important;
}

.lecture-card {
    background: transparent !important;
}

        .lecture-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .card-custom:hover .lecture-actions {
            opacity: 1;
        }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        }
        .modal-backdrop {
            z-index: 1040;
        }
        .modal {
            z-index: 1050;
        }
        .btn-action {
            padding: 6px 12px;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <div class="toast-container">
        <div id="messageToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="toast-header">
                <strong class="me-auto" id="toastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <nav class="navbar navbar-dark px-4" style="background: rgba(0, 51, 78, 0.9);">
        <a class="navbar-brand fw-bold text-white">
            <i class="bi bi-play-circle me-2"></i><?php echo htmlspecialchars($course_name); ?> Lectures
        </a>
        
        <?php if ($role == "admin" || $role == "owner"): ?>
            <button type="button" class="btn btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Add Lecture
            </button>
        <?php endif; ?>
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
                <li class="breadcrumb-item">
                    <a href="alg.PHP" class="text-white text-decoration-none">Algorithms</a>
                </li>
                <li class="breadcrumb-item active" style="color:#4dc8ff;">Lectures</li>
            </ol>
        </nav>

        <h2 class="header-title text-center mb-4">Course Lectures</h2>
        
        <?php if (empty($lectures)): ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> No lectures available yet. Add the first lecture!
            </div>
        <?php else: ?>
            <div class="row g-4" id="lecturesContainer">
                <?php foreach ($lectures as $index => $lecture): ?>
                    <div class="col-lg-4 col-md-6 lecture-card" data-id="<?php echo $lecture['Mat_ID']; ?>">
                        <div class="card-custom position-relative">
                            <?php if($role == "admin" || $role == "owner"): ?>
                                <div class="lecture-actions">
                                    <button class="btn btn-sm btn-outline-warning btn-action edit-btn" 
                                            data-id="<?php echo $lecture['Mat_ID']; ?>"
                                            data-link="<?php echo htmlspecialchars($lecture['Link']); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger btn-action delete-btn" 
                                            data-id="<?php echo $lecture['Mat_ID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                            
                            <i class="bi bi-play-circle icon-style"></i>
                            <h5 class="mt-3">Lecture <?php echo $index + 1; ?></h5>
                            <a href="<?php echo htmlspecialchars($lecture['Link']); ?>" 
                               class="btn btn-primary fw-bold mt-2" target="_blank">
                                <i class="bi bi-play-fill"></i> Watch Lecture
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Lecture</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="addForm" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="Crs_ID" value="<?php echo $Crs_ID; ?>">
                        <div class="mb-3">
                            <label for="newLink" class="form-label">Lecture Recording Link *</label>
                            <input type="url" class="form-control" id="newLink" name="link" 
                                   placeholder="https://example.com/lecture-recording" required>
                            <div class="form-text">Enter the full URL of the lecture recording</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Add Lecture</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Lecture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="Mat_ID" id="editMatId">
                        <div class="mb-3">
                            <label for="editLink" class="form-label">Lecture Link *</label>
                            <input type="url" class="form-control" id="editLink" name="link" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    <div class="modal-body">
                        <p>Are you sure you want to delete this lecture?</p>
                        <p class="text-danger">This action cannot be undone.</p>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="Mat_ID" id="deleteMatId">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const messageToast = new bootstrap.Toast(document.getElementById('messageToast'));
            
            function showToast(title, message, type = 'info') {
                const toastTitle = document.getElementById('toastTitle');
                const toastMessage = document.getElementById('toastMessage');
                
                const toastHeader = document.querySelector('#messageToast .toast-header');
                toastHeader.className = 'toast-header';
                
                switch(type) {
                    case 'success':
                        toastHeader.classList.add('bg-success', 'text-white');
                        break;
                    case 'error':
                        toastHeader.classList.add('bg-danger', 'text-white');
                        break;
                    case 'warning':
                        toastHeader.classList.add('bg-warning', 'text-dark');
                        break;
                    default:
                        toastHeader.classList.add('bg-info', 'text-white');
                }
                
                toastTitle.textContent = title;
                toastMessage.textContent = message;
                messageToast.show();
            }
            
            const addModal = new bootstrap.Modal(document.getElementById('addModal'));
            const addForm = document.getElementById('addForm');
            
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            const editForm = document.getElementById('editForm');
            const editMatId = document.getElementById('editMatId');
            const editLink = document.getElementById('editLink');
            
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const deleteForm = document.getElementById('deleteForm');
            const deleteMatId = document.getElementById('deleteMatId');
            
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const lectureId = this.getAttribute('data-id');
                    const lectureLink = this.getAttribute('data-link');
                    
                    editMatId.value = lectureId;
                    editLink.value = lectureLink;
                    editModal.show();
                });
            });
            
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const lectureId = this.getAttribute('data-id');
                    deleteMatId.value = lectureId;
                    deleteModal.show();
                });
            });
            
            addForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('algo-lectures.php?Crs_ID=<?php echo $Crs_ID; ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        addModal.hide();
                        showToast('Success', data.message, 'success');
                        
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showToast('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    showToast('Error', 'Network error: ' + error, 'error');
                });
            });
            
            editForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('algo-lectures.php?Crs_ID=<?php echo $Crs_ID; ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        editModal.hide();
                        showToast('Success', data.message, 'success');
                        
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    showToast('Error', 'Network error: ' + error, 'error');
                });
            });
            
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('algo-lectures.php?Crs_ID=<?php echo $Crs_ID; ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        deleteModal.hide();
                        showToast('Success', data.message, 'success');
                        
                        const card = document.querySelector(`.lecture-card[data-id="${deleteMatId.value}"]`);
                        if (card) {
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.8)';
                            card.style.transition = 'all 0.3s';
                            
                            setTimeout(() => {
                                card.remove();
                                
                                if (document.querySelectorAll('.lecture-card').length === 0) {
                                    document.getElementById('lecturesContainer').innerHTML = `
                                        <div class="col-12">
                                            <div class="alert alert-info text-center">
                                                <i class="bi bi-info-circle"></i> No lectures available yet. Add the first lecture!
                                            </div>
                                        </div>
                                    `;
                                }
                                
                                updateLectureNumbers();
                            }, 300);
                        } else {
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    } else {
                        showToast('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    showToast('Error', 'Network error: ' + error, 'error');
                });
            });
            
            function updateLectureNumbers() {
                const lectureCards = document.querySelectorAll('.lecture-card');
                lectureCards.forEach((card, index) => {
                    const title = card.querySelector('h5');
                    if (title) {
                        title.textContent = `Lecture ${index + 1}`;
                    }
                });
            }
            
            document.getElementById('newLink').addEventListener('blur', function() {
                let link = this.value.trim();
                if (link && !link.startsWith('http://') && !link.startsWith('https://')) {
                    this.value = 'https://' + link;
                }
            });
            
            document.getElementById('editLink').addEventListener('blur', function() {
                let link = this.value.trim();
                if (link && !link.startsWith('http://') && !link.startsWith('https://')) {
                    this.value = 'https://' + link;
                }
            });
        });
    </script>
</body>
</html>
