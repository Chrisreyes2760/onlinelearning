<?php
//this will start session and log the user session and go back to the login page
session_start();
session_destroy();
header("Location: login.php");
?>
