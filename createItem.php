<?php
include("TQGdb.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $_POST['table'];
    $model = $_POST['model'];
    $description = $_POST['description'];
    $specs = $_POST['specs'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $instock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

    // Validate the table name to prevent SQL injection
    $allowedTables = ['tbl_powertools', 'tbl_electricals', 'tbl_paints', 'tbl_plumbingfixtures', 'tbl_kitchenfixtures'];
    if (!in_array($table, $allowedTables)) {
        die("Invalid table name.");
    }

    // Handle the image upload
    if (isset($_FILES['prodImage']) && $_FILES['prodImage']['error'] === UPLOAD_ERR_OK) {
        $imageName = $_FILES['prodImage']['name'];
        $imageTmpName = $_FILES['prodImage']['tmp_name'];
        $uploadDir = "uploads/";
        $imagePath = $uploadDir . basename($imageName);

        // Ensure the uploads directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move the uploaded file to the server directory
        if (move_uploaded_file($imageTmpName, $imagePath)) {
            // Insert the record into the database
            $sql = "INSERT INTO `$table` (model, description, specs, brand, category, stock, image_path) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssis", $model, $description, $specs, $brand, $category, $instock, $imagePath);
                if (mysqli_stmt_execute($stmt)) {
                    $tab = str_replace('tbl_', '', $table); // Extract tab name from table name
                    header("Location: adminDashboard.php?tab=$tab");
                    exit();
                } else {
                    echo "Error inserting record: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                echo "Error preparing statement: " . mysqli_error($conn);
            }
        } else {
            echo "Error uploading image.";
        }
    } else {
        echo "No image uploaded or an error occurred.";
    }
}
?>