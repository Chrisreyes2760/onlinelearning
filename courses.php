<?php
//start session and connect to database
session_start();
include 'db.php';
//check to see if user is logged in and will go back if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Courses</h2>
<!--display the log in username-->

<p style="text-align:center;">Welcome, <?php echo $_SESSION['name']; ?>!</p>

<table>
<tr>
    <!--table headers -->
    <th>Course</th>
    <th>Instructor</th>
</tr>

<?php
//sql where it get the courses with instructors
$sql = "SELECT Courses.title, Instructors.name AS instructor
        FROM Courses
        JOIN Instructors ON Courses.instructor_id = Instructors.instructor_id";

$result = $conn->query($sql);
//each row is shown
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['title']}</td>
            <td>{$row['instructor']}</td>
          </tr>";
}
?>

</table>
<!--navigation links -->
<br>
<a href="enroll.php">Enroll in Course</a>
<a href="logout.php">Logout</a>

</body>
</html>