<?php
include 'db.php';

// Get data from form
$student_name = $_POST['student_name'] ?? '';
$usn = $_POST['usn'] ?? '';
$branch = $_POST['branch'] ?? '';
$year = $_POST['year'] ?? '';
$section = $_POST['section'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

// Insert into database
$stmt = $conn->prepare("INSERT INTO students (student_name, usn, branch, year, section, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssisss", $student_name, $usn, $branch, $year, $section, $phone, $address);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>