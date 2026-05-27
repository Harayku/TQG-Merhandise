<?php 
include("TQGdb.php");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password']; 

        $query = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";
        $result = $conn->query($query);
    

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['admin'] = $row['username'];
            header("Location: HomePage.php");
            exit();
        } else {
            echo "Invalid username or password";
        }
    }

        // IF ADMIN IS LOGGED IN, DISPLAY ADMIN HEADER
        // ELSE DISPLAY NORMAL HEADER
        if (isset($_SESSION['admin'])) {
            include("adminheader.php");
        } else {
            include("header.php");
        }

    ?>