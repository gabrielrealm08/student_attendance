<?php
$conn = mysqli_connect("localhost", "root", "", "student_attendance_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>