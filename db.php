<?php
$conn = new mysqli("127.0.0.1", "testuser", "1234", "student_db", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected Successfully!";
?>