<?php
session_start();
include("deleteItem.php");
include("updateItem.php");
include("createItem.php");
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN DASHBOARD</title>
    <link rel="Stylesheet" href="Style.css">
    <link rel="stylesheet" href="modal.css">

    <link rel="icon" href="Images/LOGOREFINED2.png" type="image/png">
</head>
<body>
    <!-- IF ADMIN IS LOGGED IN, DISPLAY ADMIN HEADER 
    ELSE DISPLAY NORMAL HEADER -->
    <?php
    include("adminheader.php");
    ?>
    <h2 class="adminDashboard">ADMIN DASHBOARD</h2>
        <!-- Tab Buttons -->
        <div class="tab-buttons">
            <!--Depends on Id of Div or Tab which shows -->
            <button class="tab-btn active" onclick="showTab('powertools')">Powertools</button>
            <button class="tab-btn" onclick="showTab('electricals')">Electricals</button>
            <button class="tab-btn" onclick="showTab('paints')">Paints</button>
            <button class="tab-btn" onclick="showTab('plumbingfixtures')">Plumbing Fixtures</button>
            <button class="tab-btn" onclick="showTab('kitchenfixtures')">Kitchen Fixtures</button>    
        </div>

        <!-- Powertool Table Tab -->
        <div id="powertools" class="tab active">
            <div class="table">
                <?php
                    $sql = "SELECT * FROM `tbl_powertools`";

                    $result = mysqli_query($conn, $sql);
                    echo "<button onclick=\"openCreateModal('tbl_powertools')\">Add Item</button>";
                    if ($result) {
                        // Display data in an HTML table
                        
                        echo "<table>";
                        echo "<tr>
                                <th>ID</th>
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
                            echo "
                                    <td>{$row['id']}</td>
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                    <td>
                                    <button onclick='openUpdateModal({$row['id']}, \"{$row['model']}\", \"{$row['description']}\", \"{$row['specs']}\", \"{$row['brand']}\", \"{$row['category']}\", \"{$row['stock']}\", \"tbl_powertools\")'>Update</button>
                                        <form method='POST' action='deleteItem.php' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <input type='hidden' name='table' value='tbl_powertools'>
                                            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</button>
                                        </form>
                                    </td>
                                </tr>";
                        }
                        echo "</table>";
                    }
                ?>
            </div>
        </div>

        <!-- Electrical Table Tab -->
        <div id="electricals" class="tab">
            <div class="table">
                <?php
                        $sql = "SELECT * FROM `tbl_electricals`";

                        $result = mysqli_query($conn, $sql);
                        echo "<button onclick=\"openCreateModal('tbl_electricals')\">Add Item</button>";
                        if ($result) {
                            // Display data in an HTML table
                            
                            echo "<table>";
                            echo "<tr>
                                    <th>ID</th>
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
                                echo "
                                        <td>{$row['id']}</td>
                                        <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                        <td>{$row['model']}</td>
                                        <td>{$row['description']}</td>
                                        <td>{$row['specs']}</td>
                                        <td>{$row['brand']}</td>
                                        <td>{$row['category']}</td>
                                        <td>{$inStock}</td>
                                        <td>
                                        <button onclick='openUpdateModal({$row['id']}, \"{$row['model']}\", \"{$row['description']}\", \"{$row['specs']}\", \"{$row['brand']}\", \"{$row['category']}\", \"{$row['stock']}\", \"tbl_electricals\")'>Update</button>
                                        <form method='POST' action='deleteItem.php' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <input type='hidden' name='table' value='tbl_electricals'>
                                            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</button>
                                        </form>
                                        </td>                                        
                                    </tr>";
                            }
                            echo "</table>";
                        }
                ?>
            </div>
        </div>

        <!-- Paints Table Tab -->
        <div id="paints" class="tab">
            <div class="table">
                <?php
                        $sql = "SELECT * FROM `tbl_paints`";

                        $result = mysqli_query($conn, $sql);
                        echo "<button onclick=\"openCreateModal('tbl_paints')\">Add Item</button>";
                        if ($result) {
                            // Display data in an HTML table
                            
                            echo "<table>";
                            echo "<tr>
                                    <th>ID</th>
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
                                echo "  
                                        <td>{$row['id']}</td>
                                        <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                        <td>{$row['model']}</td>
                                        <td>{$row['description']}</td>
                                        <td>{$row['specs']}</td>
                                        <td>{$row['brand']}</td>
                                        <td>{$row['category']}</td>
                                        <td>{$inStock}</td>
                                        <td>
                                        <button onclick='openUpdateModal({$row['id']}, \"{$row['model']}\", \"{$row['description']}\", \"{$row['specs']}\", \"{$row['brand']}\", \"{$row['category']}\", \"{$row['stock']}\", \"tbl_paints\")'>Update</button>
                                        <form method='POST' action='deleteItem.php' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <input type='hidden' name='table' value='tbl_paints'>
                                            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</button>
                                        </form>
                                    </tr>";
                            }
                            echo "</table>";
                        }
                ?>
            </div>
        </div>

        <!-- Plumbing Fixtures Table Tab -->
        <div id="plumbingfixtures" class="tab">
            <div class="table">
                <?php
                        $sql = "SELECT * FROM `tbl_plumbingfixtures`";

                        $result = mysqli_query($conn, $sql);
                        echo "<button onclick=\"openCreateModal('tbl_plumbingfixtures')\">Add Item</button>";
                        if ($result) {
                            // Display data in an HTML table
                            
                            echo "<table>";
                            echo "<tr>
                                    <th>ID</th>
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
                                echo "  
                                        <td>{$row['id']}</td>
                                        <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                        <td>{$row['model']}</td>
                                        <td>{$row['description']}</td>
                                        <td>{$row['specs']}</td>
                                        <td>{$row['brand']}</td>
                                        <td>{$row['category']}</td>
                                        <td>{$inStock}</td>
                                        <td>
                                        <button onclick='openUpdateModal({$row['id']}, \"{$row['model']}\", \"{$row['description']}\", \"{$row['specs']}\", \"{$row['brand']}\", \"{$row['category']}\", \"{$row['stock']}\", \"tbl_plumbingfixtures\")'>Update</button>
                                        <form method='POST' action='deleteItem.php' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <input type='hidden' name='table' value='tbl_plumbingfixtures'>
                                            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</button>
                                        </form>
                                    </tr>";
                            }
                            echo "</table>";
                        }
                ?>
            </div>
        </div>

        <!-- Kitchen Fixtures Table Tab -->
        <div id="kitchenfixtures" class="tab">
            <div class="table">
                <?php
                        $sql = "SELECT * FROM `tbl_kitchenfixtures`";

                        $result = mysqli_query($conn, $sql);
                        echo "<button onclick=\"openCreateModal('tbl_kitchenfixtures')\">Add Item</button>";
                        if ($result) {
                            // Display data in an HTML table
                            
                            echo "<table>";
                            echo "<tr>
                                    <th>ID</th>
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
                                echo "  
                                        <td>{$row['id']}</td>
                                        <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                        <td>{$row['model']}</td>
                                        <td>{$row['description']}</td>
                                        <td>{$row['specs']}</td>
                                        <td>{$row['brand']}</td>
                                        <td>{$row['category']}</td>
                                        <td>{$inStock}</td>
                                        <td>
                                        <button onclick='openUpdateModal({$row['id']}, \"{$row['model']}\", \"{$row['description']}\", \"{$row['specs']}\", \"{$row['brand']}\", \"{$row['category']}\", \"{$row['stock']}\", \"tbl_kitchenfixtures\")'>Update</button>
                                        <form method='POST' action='deleteItem.php' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <input type='hidden' name='table' value='tbl_kitchenfixtures'>
                                            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</button>
                                        </form>
                                    </tr>";
                            }
                            echo "</table>";
                        }
                ?>
            </div>
        </div>

<!-- Update Modal Window -->
<div id="updateModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUpdateModal()">&times;</span>
        <h2>Update Item</h2>
        <form method="POST" action="UpdateItem.php" enctype="multipart/form-data">
            <input type="hidden" name="id" id="updateId">
            <input type="hidden" name="table" id="updateTable">
            <label for="prodImage">Update Product Image:</label>
            <input type="file" name="prodImage" id="updateProdImage" accept="image/*"><br>
            <label for="model">Model:</label>
            <input type="text" name="model" id="updateModel" required><br>
            <label for="description">Description:</label>
            <input type="text" name="description" id="updateDescription" required><br>
            <label for="specs">Specs:</label>
            <input type="text" name="specs" id="updateSpecs" required><br>
            <label for="brand">Brand:</label>
            <input type="text" name="brand" id="updateBrand" required><br>
            <label for="category">Category:</label>
            <input type="text" name="category" id="updateCategory" required><br>

            <label for="stock">In Stock:</label>
            <label for="stockYes">Yes</label><br>
            <input type="radio" id="stockYes" name="stock" value="1">
            <label for="stockNo">No</label><br>
            <input type="radio" id="stockNo" name="stock" value="0"><br>

            <button type="submit">Update</button>
        </form>
    </div>
</div>

<!-- Create Modal Window -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeCreateModal()">&times;</span>
        <h2>Add Item</h2>
        <form method="POST" action="createItem.php" enctype="multipart/form-data">
            <input type="hidden" name="table" id="createTable">
            <label for="prodImage">Product Image:</label>
            <input type="file" name="prodImage" id="createProdImage" accept="image/*" required><br>
            <label for="model">Model:</label>
            <input type="text" name="model" id="createModel" required><br>
            <label for="description">Description:</label>
            <input type="text" name="description" id="createDescription" required><br>
            <label for="specs">Specs:</label>
            <input type="text" name="specs" id="createSpecs" required><br>
            <label for="brand">Brand:</label>
            <input type="text" name="brand" id="createBrand" required><br>
            <label for="category">Category:</label>
            <input type="text" name="category" id="createCategory" required><br>

            <label for="stock">In Stock:</label>
            <label for="stockYes">Yes</label><br>
            <input type="radio" id="stockYes" name="stock" value="1">
            <label for="stockNo">No</label><br>
            <input type="radio" id="stockNo" name="stock" value="0"><br>
            
            <button type="submit">Add</button>
        </form>
    </div>
</div>
    <script src="modal.js"></script>
    <script src="changeTab.js"></script>
    <footer class="footer">
    <div class="footer-top">
      <div class="help-section">
        <h2>Need Help?</h2>
        <p>Don’t worry, we are here for you.</p>
        <div class="contact-method">
          <span class="icon">💬</span>
          <div>
            <strong>Live Chat</strong><br>
            Every day | 8:00AM - 5:00PM
          </div>
        </div>
        <div class="contact-method">
          <span class="icon">📞</span>
          <div>
            <strong>(02) 8 8945266</strong><br>
            Every day | 8:00AM - 5:00PM<br>
            (Excluding the following public holidays: New Year’s Day,<br>
            Maundy Thursday, Good Friday,<br>
            All Saint’s Day & Christmas Day)
          </div>
        </div>
      </div>

      <div class="footer-columns">
        <div>
          <h4>Company Info</h4>
          <ul>
            <li>About TQG Merchandise</li>
            <li>Store Locations</li>
            <li>Privacy Notice</li>
            <li>Pricing Policy</li>
            <li>Product Warranty</li>
            <li>Terms of Use</li>
          </ul>
        </div>
        <div>
          <h4>Customer Care</h4>
          <ul>
            <li>FAQ</li>
            <li>Collect and Deliver</li>
            <li>Payment Options</li>
            <li>Contact Us</li>
            <li>Returns and Exchange</li>
            <li>Design Hub Service</li>
            <li>Tile Cutting Service</li>
          </ul>
        </div>
        <div>
          <h4>We Accept</h4>
          <div class="payments">
            <img src="Images/masterCard.png" alt="Mastercard">
            <img src="Images/visa.png" alt="Visa">
            <img src="Images/bancnet.png" alt="BancNet">
            <img src="Images/gcash.png" alt="GCash">
          </div>
        </div>
        <div>
          <h4>Find Us On</h4>
          <div class="socials">
            <span>📘</span><span>📸</span><span>▶️</span><span>🎵</span><br>
            <span>📞</span><span>🔗</span><span>📌</span>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 TQG Merchandise. ALL RIGHTS RESERVED.
    </div>
  </footer>
</body>
</html>