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

// بدء transaction
$conn->autocommit(FALSE);

try {
    // حذف المواد التعليمية
    $delete_materials = "DELETE FROM MATERIAL WHERE Crs_ID = $Crs_ID";
    $conn->query($delete_materials);
    
    // جلب جميع التمارين المرتبطة
    $trainings_result = $conn->query("SELECT Tr_ID FROM TRAINING WHERE Crs_ID = $Crs_ID");
    
    while ($training = $trainings_result->fetch_assoc()) {
        $Tr_ID = $training['Tr_ID'];
        
        // جلب جميع الأسئلة
        $questions_result = $conn->query("SELECT Q_ID FROM QUESTION WHERE Tr_ID = $Tr_ID");
        
        while ($question = $questions_result->fetch_assoc()) {
            $Q_ID = $question['Q_ID'];
            
            // حذف الخيارات
            $conn->query("DELETE FROM CHOICE WHERE Q_ID = $Q_ID");
            
            // حذف السؤال
            $conn->query("DELETE FROM QUESTION WHERE Q_ID = $Q_ID");
        }
        
        // حذف المحاولات
        $conn->query("DELETE FROM ATTEMPT WHERE Tr_ID = $Tr_ID");
        
        // حذف التمرين
        $conn->query("DELETE FROM TRAINING WHERE Tr_ID = $Tr_ID");
    }
    
    // حذف الكورس
    $conn->query("DELETE FROM COURSE WHERE Crs_ID = $Crs_ID");
    
    // تأكيد العملية
    $conn->commit();
    $conn->autocommit(TRUE);
    
    header("Location: courses.php?deleted=1");
    exit();
    
} catch (Exception $e) {
    // التراجع
    $conn->rollback();
    $conn->autocommit(TRUE);
    header("Location: courses.php?error=1");
    exit();
}
?>