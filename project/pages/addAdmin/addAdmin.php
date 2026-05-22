<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}


$currentRole = strtolower($_SESSION['Role']); 

$studentStats = [
    'total_students' => 0,
    'owners' => 0,
    'admins' => 0,
    'normal_students' => 0,
    'total_courses' => 0
];

if ($currentRole == "owner") {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM student");
    $stmt->execute();
    $result = $stmt->get_result();
    $studentStats['total_students'] = $result->fetch_assoc()['total'];
    
    $stmt = $conn->prepare("SELECT Role, COUNT(*) as count FROM student GROUP BY Role");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $role = strtolower($row['Role']);
        if ($role == "owner") {
            $studentStats['owners'] = $row['count'];
        } elseif ($role == "admin") {
            $studentStats['admins'] = $row['count'];
        } elseif ($role == "normalstudent") {
            $studentStats['normal_students'] = $row['count'];
        }
    }
    
    // جلب عدد الكورسات الإجمالي
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM course");
    $stmt->execute();
    $result = $stmt->get_result();
    $studentStats['total_courses'] = $result->fetch_assoc()['total'];
}

$searchResult = null;
$errorSearch = "";
$updateMsg = "";

if (isset($_POST['search'])) {
    $studID = trim($_POST['studentId']);

    $sql = "SELECT Stud_ID, FName, LName, Email, Role, 
            (SELECT Phone FROM stdphone WHERE stdphone.Stud_ID = student.Stud_ID LIMIT 1) AS Phone
            FROM student WHERE Stud_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $studID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $errorSearch = "No student found with this ID.";
    } else {
        $searchResult = $result->fetch_assoc();
    }
}

if (isset($_POST['saveRole'])) {
    $studID   = $_POST['studID'];
    $newRole  = strtolower($_POST['newRole']);
    $oldRole  = strtolower($_POST['oldRole']);

    if ($currentRole == "owner") {
        if ($oldRole == "owner" && $newRole != "owner") {
            $updateMsg = "❌ You cannot downgrade another owner.";
        } else {
            $sql = "UPDATE student SET Role = ? WHERE Stud_ID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $newRole, $studID);
            $stmt->execute();
            $updateMsg = "✔ Role updated successfully.";
            
            // تحديث الإحصائيات بعد التعديل
            if ($oldRole != $newRole) {
                if ($oldRole == "owner") {
                    $studentStats['owners']--;
                } elseif ($oldRole == "admin") {
                    $studentStats['admins']--;
                } elseif ($oldRole == "normalstudent") {
                    $studentStats['normal_students']--;
                }
                
                if ($newRole == "owner") {
                    $studentStats['owners']++;
                } elseif ($newRole == "admin") {
                    $studentStats['admins']++;
                } elseif ($newRole == "normalstudent") {
                    $studentStats['normal_students']++;
                }
            }
        }
    } elseif ($currentRole == "admin") {
        if ($oldRole == "owner") {
            $updateMsg = "❌ You cannot modify an owner.";
        } elseif ($newRole == "owner") {
            $updateMsg = "❌ Admin cannot assign owner role.";
        } else {
            $sql = "UPDATE student SET Role = ? WHERE Stud_ID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $newRole, $studID);
            $stmt->execute();
            $updateMsg = "✔ Role updated successfully.";
        }
    } else {
        $updateMsg = "❌ You are not allowed to change roles.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranks and Research</title>

    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: "El Messiri", sans-serif;
            background: url(../../assist/imge/mainback.png) no-repeat center/cover fixed;
        }

        /* Breadcrumb Style Like Image */
        .breadcrumb-box {
            background: #06283D;
            padding: 10px 25px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .breadcrumb {
            background: transparent !important;
            margin-bottom: 0;
        }

        .breadcrumb a {
            color: white !important;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .breadcrumb i {
            color: white;
            margin-right: 6px;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            color: white;
        }

        .breadcrumb-item.active {
            color: #00BFFF !important;
            font-weight: 700;
        }

        /* Boxes */
        .search-box {
            background: rgba(255, 255, 255, 0.88);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.18);
            max-width: 550px;
            margin: 20px auto;
        }

        .result-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.22);
        }

        /* Student Statistics Section (للأونر فقط) */
        .stats-section {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            border-left: 5px solid #00BFFF;
        }
        
        .stats-title {
            color: #06283D;
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #06283D;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-card-total {
            border-top: 4px solid #28a745;
        }
        
        .stat-card-owners {
            border-top: 4px solid #dc3545;
        }
        
        .stat-card-admins {
            border-top: 4px solid #ffc107;
        }
        
        .stat-card-students {
            border-top: 4px solid #17a2b8;
        }
        
        .stat-card-courses {
            border-top: 4px solid #6f42c1;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        h2 {
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Global Message -->
    <?php if ($updateMsg): ?>
        <div class="alert <?= str_contains($updateMsg, '✔') ? 'alert-success' : 'alert-danger' ?> text-center fw-bold">
            <?= $updateMsg ?>
        </div>
    <?php endif; ?>

    <!-- Breadcrumb BOX (Same Shape As Image) -->
    <div class="breadcrumb-box mt-4 d-flex justify-content-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="../mainPages/mainPages.php">
                    <i class="bi bi-people-fill"></i> Home
                </a>
            </li>
            <li class="breadcrumb-item active">Ranks and Research</li>
        </ol>
    </div>

    <h2 class="text-center fw-bold mt-4">🔷 Ranks and Research</h2>

    <!-- Student Statistics Section (للأونر فقط) -->
    <?php if ($currentRole == "owner"): ?>
    <div class="stats-section">
        <h3 class="stats-title">
            Student Statistics and Courses
        </h3>
        
        <div class="stats-grid">
            <div class="stat-card stat-card-total">
                <div class="stat-icon">
                    <i class="bi bi-people-fill text-success"></i>
                </div>
                <div class="stat-value"><?= $studentStats['total_students'] ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            
            <div class="stat-card stat-card-owners">
                <div class="stat-icon">
                    <i class="bi bi-shield-fill-check text-danger"></i>
                </div>
                <div class="stat-value"><?= $studentStats['owners'] ?></div>
                <div class="stat-label">Owners</div>
            </div>
            
            <div class="stat-card stat-card-admins">
                <div class="stat-icon">
                    <i class="bi bi-shield-fill text-warning"></i>
                </div>
                <div class="stat-value"><?= $studentStats['admins'] ?></div>
                <div class="stat-label">Admins</div>
            </div>
            
            <div class="stat-card stat-card-students">
                <div class="stat-icon">
                    <i class="bi bi-person-fill text-info"></i>
                </div>
                <div class="stat-value"><?= $studentStats['normal_students'] ?></div>
                <div class="stat-label">Students</div>
            </div>
            
            <div class="stat-card stat-card-courses">
                <div class="stat-icon">
                    <i class="bi bi-book-fill text-primary"></i>
                </div>
                <div class="stat-value"><?= $studentStats['total_courses'] ?></div>
                <div class="stat-label">Total Courses</div>
            </div>
        </div>
        
       
    </div>
    <?php endif; ?>

    <!-- Search Box -->
    <div class="search-box">
        <form method="POST">
            <label class="fw-bold mb-2">Enter Student ID</label>

            <div class="input-group">
                <input type="number" name="studentId" placeholder="Enter the ID of student" class="form-control fs-5 p-2" required >
                <button class="btn btn-primary px-4 fs-5" name="search">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

            <?php if ($errorSearch): ?>
                <p class="text-danger mt-2 fw-bold"><?= $errorSearch ?></p>
            <?php endif; ?>
        </form>
    </div>

    <!-- Result Card -->
    <?php if ($searchResult): ?>
        <div class="result-card">

            <h4 class="fw-bold text-primary mb-3">Student Information</h4>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Name:</label>
                    <p class="text-muted"><?= $searchResult['FName'] . " " . $searchResult['LName'] ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Email:</label>
                    <p class="text-muted"><?= $searchResult['Email'] ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Phone:</label>
                    <p class="text-muted"><?= $searchResult['Phone'] ?? '—' ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Current Role:</label>
                    <p class="text-muted">
                        <?php 
                        $role = $searchResult['Role'];
                        if (strtolower($role) == "owner") {
                            echo '<span class="badge bg-danger p-2">Owner</span>';
                        } elseif (strtolower($role) == "admin") {
                            echo '<span class="badge bg-warning p-2">Admin</span>';
                        } else {
                            echo '<span class="badge bg-info p-2">Student</span>';
                        }
                        ?>
                    </p>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="studID" value="<?= $searchResult['Stud_ID'] ?>">
                <input type="hidden" name="oldRole" value="<?= $searchResult['Role'] ?>">

                <label class="fw-bold mt-2">Change Role</label>
                <select class="form-select fs-5" name="newRole" required>
                    <option value="">Choose...</option>
                    <option value="normalstudent">Student</option>
                    <option value="admin">Admin</option>

                    <?php if ($currentRole == "owner"): ?>
                        <option value="owner">Owner</option>
                    <?php endif; ?>
                </select>

                <button class="btn btn-success w-100 mt-4 btn-save" name="saveRole">
                    Save
                </button>
            </form>
        </div>
    <?php endif; ?>

</div>

</body>
</html>