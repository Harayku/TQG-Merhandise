<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$dbname = "tqgdb";

$conn = new mysqli($host, $user, $pass, $dbname);

try{
    $conn = mysqli_connect($host, $user, $pass, $dbname);
} catch (mysqli_sql_exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>