<?php
session_start();
include 'db.php';
// user log in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enroll</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Enroll in Course</h2>

<div class="container">
<form method="POST">
    <!-- user will enter course id-->
    <input type="number" name="course_id" placeholder="Course ID" required>
    <input type="submit" name="enroll" value="Enroll">
</form>
</div>

<?php
// check if submitted
if (isset($_POST['enroll'])) {
    //get logged in info from session
    $student_id = $_SESSION['student_id'];
    $course_id = $_POST['course_id'];
    //insert enrollment into database
    $stmt = $conn->prepare("INSERT INTO Enrollments (student_id, course_id, enrollment_date) VALUES (?, ?, CURDATE())");
    $stmt->bind_param("ii", $student_id, $course_id);

    if ($stmt->execute()) {
        echo "<p class='success'>Enrolled successfully!</p>";
    } else {
        echo "<p class='error'>Error occurred</p>";
    }
}
?>

</body>
</html>