<?php
include 'db.php';

// Get data from form
$id = $_POST['id'] ?? '';
$student_name = $_POST['student_name'] ?? '';
$usn = $_POST['usn'] ?? '';
$branch = $_POST['branch'] ?? '';
$year = $_POST['year'] ?? '';
$section = $_POST['section'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

// Update student record
$stmt = $conn->prepare("UPDATE students SET student_name=?, usn=?, branch=?, year=?, section=?, phone=?, address=? WHERE id=?");
$stmt->bind_param("sssisssi", $student_name, $usn, $branch, $year, $section, $phone, $address, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>