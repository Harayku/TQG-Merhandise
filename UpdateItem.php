<?php
include("TQGdb.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $model = $_POST['model'];
    $description = $_POST['description'];
    $specs = $_POST['specs'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $table = $_POST['table'];
    $instock = $_POST['stock'];

    // Validate the table name to prevent SQL injection
    $allowedTables = ['tbl_powertools', 'tbl_electricals', 'tbl_paints', 'tbl_plumbingfixtures', 'tbl_kitchenfixtures'];
    if (!in_array($table, $allowedTables)) {
        die("Invalid table name.");
    }

    // Handle the image upload
    $imagePath = null;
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
        if (!move_uploaded_file($imageTmpName, $imagePath)) {
            die("Error uploading image.");
        }
    }

    // Update the record in the database
    if ($imagePath) {
        // If a new image is uploaded, update the image path
        $sql = "UPDATE `$table` SET 
                image_path = ?, 
                model = ?, 
                description = ?, 
                specs = ?, 
                brand = ?, 
                category = ?, 
                stock = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $imagePath, $model, $description, $specs, $brand, $category, $instock,  $id);
    } else {
        // If no new image is uploaded, keep the existing image path
        $sql = "UPDATE `$table` SET 
                model = ?, 
                description = ?, 
                specs = ?, 
                brand = ?, 
                category = ?, 
                stock = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $model, $description, $specs, $brand, $category, $instock, $id);
    }

    if ($stmt->execute()) {
        header("Location: adminDashboard.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
?>