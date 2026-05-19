<?php
include "db.php";

$id = $_GET["id"];

$result = mysqli_query($conn, "SELECT * FROM attendance WHERE id=$id");

$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST["student_name"];
    $course = $_POST["course"];
    $status = $_POST["status"];
    $attendance_date = $_POST["attendance_date"];

    mysqli_query($conn, "UPDATE attendance

    SET

    student_name='$student_name',
    course='$course',
    status='$status',
    attendance_date='$attendance_date'

    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Edit Attendance</h1>

<form method="POST">

    <input type="text"
           name="student_name"
           value="<?php echo $row['student_name']; ?>"
           required>

    <input type="text"
           name="course"
           value="<?php echo $row['course']; ?>"
           required>

    <select name="status" required>

        <option value="Present"
        <?php if($row['status']=="Present") echo "selected"; ?>>
        Present
        </option>

        <option value="Absent"
        <?php if($row['status']=="Absent") echo "selected"; ?>>
        Absent
        </option>

    </select>

    <input type="date"
           name="attendance_date"
           value="<?php echo $row['attendance_date']; ?>"
           required>

    <button type="submit">
        Update Attendance
    </button>

</form>

</body>
</html>