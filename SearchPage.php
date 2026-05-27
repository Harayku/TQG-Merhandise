<?php
session_start();
include("TQGdb.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
    <link rel="Stylesheet" href="Style.css">
    <link rel="icon" href="Images/LOGOREFINED2.png" type="image/png">
</head>
<body>
    <!-- LOGIN FORM DISAPPEAR WHEN LOGIN AND APPEAR WHEN LOGOUT --> 
    <?php if (!isset($_SESSION['admin'])): ?>
    <form class="login" method="POST">
        <p>LOGIN</p>
        <input class="input1"type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button class="loginBtn" type="submit">Login</button>
    </form>
    <?php endif; ?>
    <!-- NAVIGATION BAR (USING INCLUDE FUNC) W/LOGIN -->
    <?php
    include("login.php");
    ?>
    <div class="table">
            <?php
            try {
                if (isset($_GET["search"])) {
                    $search = mysqli_real_escape_string($conn, $_GET["search"]);
                    $sql = "SELECT * FROM `tbl_powertools`  WHERE `model` LIKE '%$search%'"
                        . " OR `description` LIKE '%$search%'"
                        . " OR `specs` LIKE '%$search%'"
                        . " OR `brand` LIKE '%$search%'"
                        . " OR `category` LIKE '%$search%'"
                        . " UNION "
                        . " SELECT * FROM `tbl_paints` WHERE `model` LIKE '%$search%'"
                        . " OR `description` LIKE '%$search%'"
                        . " OR `specs` LIKE '%$search%'"
                        . " OR `brand` LIKE '%$search%'"
                        . " OR `category` LIKE '%$search%'"
                        . " UNION "
                        . " SELECT * FROM `tbl_electricals` WHERE `model` LIKE '%$search%'"
                        . " OR `description` LIKE '%$search%'"
                        . " OR `specs` LIKE '%$search%'"
                        . " OR `brand` LIKE '%$search%'"
                        . " OR `category` LIKE '%$search%'"
                        . " UNION "
                        . " SELECT * FROM `tbl_plumbingfixtures` WHERE `model` LIKE '%$search%'"
                        . " OR `description` LIKE '%$search%'"
                        . " OR `specs` LIKE '%$search%'"
                        . " OR `brand` LIKE '%$search%'"
                        . " OR `category` LIKE '%$search%'"
                        . " UNION "
                        . " SELECT * FROM `tbl_kitchenfixtures` WHERE `model` LIKE '%$search%'"
                        . " OR `description` LIKE '%$search%'"
                        . " OR `specs` LIKE '%$search%'"
                        . " OR `brand` LIKE '%$search%'"
                        . " OR `category` LIKE '%$search%'";

                    // Apply category filter
                    if (!empty($_GET["filter"]) && $_GET["filter"] != 'all') {
                        $filter = mysqli_real_escape_string($conn, $_GET["filter"]);
                        $sql = "SELECT * FROM `tbl_powertools` WHERE (`model` LIKE '%$search%' OR `description` LIKE '%$search%' OR `specs` LIKE '%$search%' OR `brand` LIKE '%$search%' OR `category` LIKE '%$search%') AND `category` LIKE '%$filter%'"
                            . " UNION "
                            . "SELECT * FROM `tbl_paints` WHERE (`model` LIKE '%$search%' OR `description` LIKE '%$search%' OR `specs` LIKE '%$search%' OR `brand` LIKE '%$search%' OR `category` LIKE '%$search%') AND `category` LIKE '%$filter%'"
                            . " UNION "
                            . "SELECT * FROM `tbl_electricals` WHERE (`model` LIKE '%$search%' OR `description` LIKE '%$search%' OR `specs` LIKE '%$search%' OR `brand` LIKE '%$search%' OR `category` LIKE '%$search%') AND `category` LIKE '%$filter%'"
                            . " UNION "
                            . "SELECT * FROM `tbl_plumbingfixtures` WHERE (`model` LIKE '%$search%' OR `description` LIKE '%$search%' OR `specs` LIKE '%$search%' OR `brand` LIKE '%$search%' OR `category` LIKE '%$search%') AND `category` LIKE '%$filter%'"
                            . " UNION "
                            . "SELECT * FROM `tbl_kitchenfixtures` WHERE (`model` LIKE '%$search%' OR `description` LIKE '%$search%' OR `specs` LIKE '%$search%' OR `brand` LIKE '%$search%' OR `category` LIKE '%$search%') AND `category` LIKE '%$filter%'"
                            ;
                    }

                    $userFilter = $_GET["filter"];

                    $result = mysqli_query($conn, $sql);
                
                    if ($result) {
                        // Display data in an HTML table
                        echo "<table>";
                        echo "<tr>
                                <th>IMAGE</th>
                                <th>MODEL</th>
                                <th>DESCRIPTION</th>
                                <th>SPECS</th>
                                <th>BRAND</th>
                                <th>CATEGORY</th>
                                <th>IN STOCK</th>
                              </tr>";

                        // Fetch and display each row
                        while ($row = mysqli_fetch_assoc($result)) {
                               $inStock = $row['stock'] ? "Yes" : "No"; // Check if in stock
                            echo "<tr onclick=\"window.location.href='ProductPage.php#{$userFilter}';\" style='cursor: pointer;'>
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>  
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                  </tr></a>";
                        }
                        echo "</table>";
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                }
            } catch (mysqli_sql_exception $e) {
                echo "Connection failed: " . $e->getMessage();
            }
            ?>
    </div>
</body>
</html>