<?php
session_start();
?>
<html>
<head>
    <title>Location</title>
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


<div class="map">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3858.8791625044623!2d120.95503141177733!3d14.719423074095038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b3bdc0779edd%3A0xdb41c729b9b9b52a!2sTQG%20Merchandising%20Malanday!5e0!3m2!1sen!2sph!4v1744941624471!5m2!1sen!2sph" 
        width="600" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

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