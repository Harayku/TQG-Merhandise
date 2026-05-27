<?php
session_start();
session_unset();
session_destroy();
header("Location: HomePage.php"); // Redirect to login page
exit();
?>
