<?php
session_start();
include("TQGdb.php");
?>
<html>
<head>
    <title>Product</title>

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
    <section>
    <h2>Product Catalog</h2>
        <!-- Powertool Table Tab -->
        <div>
            <h2 id="Powertools">Powertools</h2>
            <div class="table">
            <?php
                    $sql = "SELECT * FROM `tbl_powertools`";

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
                            echo "
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                  </tr>";
                        }
                        echo "</table>";
                    }
            ?>
            </div>
        </div>

        <!-- Electricals Table Tab -->
        <div>
            <h2  id="Electricals">Electricals</h2>
            <div class="table">
                <?php
                        $sql = "SELECT * FROM `tbl_electricals`";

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
                                echo "
                                        <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                        <td>{$row['model']}</td>
                                        <td>{$row['description']}</td>
                                        <td>{$row['specs']}</td>
                                        <td>{$row['brand']}</td>
                                        <td>{$row['category']}</td>
                                        <td>{$inStock}</td>
                                    </tr>";
                            }
                            echo "</table>";
                        }
                ?>
            </div>
        </div>

        <!-- Paints Table Tab -->
        <div>
            <h2 id="Paints">Paints</h2>
            <div class="table">
            <?php
                    $sql = "SELECT * FROM `tbl_paints`";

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
                            echo "
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                  </tr>";
                        }
                        echo "</table>";
                    }
            ?>
            </div>
        </div>

        <!-- Plumbing Fixtures Table Tab -->
        <div>
            <h2 id="PlumbingFixtures">Plumbing Fixtures</h2>
            <div class="table">
            <?php
                    $sql = "SELECT * FROM `tbl_plumbingfixtures`";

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
                            echo "
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td> 
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                  </tr>";
                        }
                        echo "</table>";
                    }
            ?>
            </div>
        </div>

        <!-- Kitchen Fixtures Table Tab -->
        <div>
            <h2 id="KitchenFixtures">Kitchen Fixtures</h2>
            <div class="table">
            <?php
                    $sql = "SELECT * FROM `tbl_kitchenfixtures`";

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
                            echo "
                                    <td><img src='{$row['image_path']}' alt='{$row['model']}' style='width:100px; height:100px;'></td>                       
                                    <td>{$row['model']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['specs']}</td>
                                    <td>{$row['brand']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$inStock}</td>
                                  </tr>";
                        }
                        echo "</table>";
                    }
            ?>
            </div>
        </div>
    </section>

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