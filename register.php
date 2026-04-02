<?php
// connect it to the database
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Register</h2>

<div class="container">
<form method="POST">
    <!-- user inputs -->
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <!--submit button-->
    <input type="submit" name="submit" value="Register">
</form>
</div>

<?php
// check if form is submitted and get user input
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    // use statement to insert into database
    $stmt = $conn->prepare("INSERT INTO Students (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo "<p class='success'>Registered successfully!</p>";
    } else {
        echo "<p class='error'>Error occurred</p>";
    }
}
?>

</body>
</html>