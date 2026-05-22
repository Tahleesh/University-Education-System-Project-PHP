<?php
session_start();
require "../../config/config.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../sinPages/sin-in/sin-inEn.php");
    exit;
}

$role = $_SESSION['Role'] ?? "";
if ($role != "admin" && $role != "owner") {
    
    http_response_code(403);
    die("Unauthorized access");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: manage-exercises.php?Crs_ID=" . urlencode($_GET['Crs_ID'] ?? '1'));
    exit;
}


$Tr_ID = isset($_POST['Tr_ID']) ? (int) $_POST['Tr_ID'] : 0;
$Crs_ID = isset($_POST['Crs_ID']) ? (int) $_POST['Crs_ID'] : 0;

if ($Tr_ID <= 0) {
    die("Invalid training ID");
}


$checkStmt = $conn->prepare("SELECT Crs_ID FROM TRAINING WHERE Tr_ID = ?");
$checkStmt->bind_param("i", $Tr_ID);
$checkStmt->execute();
$checkRes = $checkStmt->get_result();
$exists = $checkRes->fetch_assoc();
$checkStmt->close();

if (!$exists) {
    die("Training not found.");
}


if ($Crs_ID > 0 && $exists['Crs_ID'] != $Crs_ID) {
  
    $Crs_ID = (int)$exists['Crs_ID'];
}


$stmt = $conn->prepare("DELETE FROM TRAINING WHERE Tr_ID = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $Tr_ID);

if ($stmt->execute()) {
    $stmt->close();
   
    header("Location: manage-exercises.php?Crs_ID=" . urlencode($Crs_ID));
    exit;
} else {
    $stmt->close();
    die("Error deleting exercise: " . $conn->error);
}
