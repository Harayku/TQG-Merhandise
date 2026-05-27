<?php
include("TQGdb.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['table'])) {
    $id = intval($_POST['id']);
    $table = $_POST['table'];

    // Validate the table name to prevent SQL injection
    $allowedTables = ['tbl_powertools', 'tbl_electricals', 'tbl_paints', 'tbl_plumbingfixtures', 'tbl_kitchenfixtures'];
    if (!in_array($table, $allowedTables)) {
        die("Invalid table name.");
    }

    // Delete the record from the database
    $sql = "DELETE FROM `$table` WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: adminDashboard.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>