<?php

$conn = mysqli_connect(
    "sql201.infinityfree.com",
    "if0_41974565",
    "Oghenevoke2003",
    "if0_41974565_student_attendance_db"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>