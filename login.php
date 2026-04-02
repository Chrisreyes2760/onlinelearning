<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login</h2>

<div class="container">
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" name="login" value="Login">
</form>
</div>

<?php
// logging button was clicked
if (isset($_POST['login'])) {
    //user input
    $email = $_POST['email'];
    $password = $_POST['password'];
    //sql query
    $stmt = $conn->prepare("SELECT * FROM Students WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        //save user info
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['name'] = $row['name'];
        // go back to course page 
        header("Location: courses.php");
    } else {
        echo "<p class='error'>Invalid login</p>";
    }
}
?>

</body>
</html>