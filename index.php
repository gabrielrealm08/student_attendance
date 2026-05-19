<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST["student_name"];
    $course = $_POST["course"];
    $status = $_POST["status"];
    $attendance_date = $_POST["attendance_date"];

    $sql = "INSERT INTO attendance
    (student_name, course, status, attendance_date)

    VALUES

    ('$student_name', '$course', '$status', '$attendance_date')";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Student Attendance System</h1>

<form method="POST">

    <input type="text"
           name="student_name"
           placeholder="Enter student name"
           required>

    <input type="text"
           name="course"
           placeholder="Enter course"
           required>

    <select name="status" required>
        <option value="">Select Attendance</option>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
    </select>

    <input type="date"
           name="attendance_date"
           required>

    <button type="submit">
        Save Attendance
    </button>

</form>

<h2>Attendance Records</h2>

<?php

$result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {

    echo "<div class='card'>";

    echo "<h3>" . $row['student_name'] . "</h3>";

    echo "<p><strong>Course:</strong> "
         . $row['course']
         . "</p>";

    echo "<p><strong>Status:</strong> "
         . $row['status']
         . "</p>";

    echo "<p><strong>Date:</strong> "
         . $row['attendance_date']
         . "</p>";

    echo "<a class='edit-btn' href='edit.php?id="
     . $row['id']
     . "'>Edit</a> ";

    echo "<a class='delete-btn' href='delete.php?id="
     . $row['id']
     . "'>Delete</a>";

    echo "</div>";
}
?>

</body>
</html>