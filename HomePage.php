<?php
session_start();
?>
<html>
<head>
    <title>Home</title>

    <!-- THIS IS FOR GOOGLE FONTS LINKS-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
    
    <!-- LINK FOR SWIPER JS CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- STYLESHEET LINK-->
    <link rel="Stylesheet" href="Style.css">
    <link rel="Stylesheet" href="formStyle.css">

    <link rel="icon" href="Images/LOGOREFINED2.png" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
    <script type="text/javascript"
        src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
    </script>
    <script type="text/javascript">
      (function(){
        emailjs.init("fBI5fryfJ3967Tr3L");
      })();
    </script>
    <script src="email.js"></script>
</head>
<body>
    <!-- LOGIN FORM DISAPPEAR WHEN LOGIN AND APPEAR WHEN LOGOUT --> 
    <?php if (!isset($_SESSION['admin'])): ?>
    <form class="login" method="POST">
        <p>LOGIN</p>
        <input class="input1"type="text" name="username" placeholder="Username"><br>
        <input class="input1"type="password" name="password" placeholder="Password"><br>
        <button class="loginBtn" type="submit">Login</button>
    </form>
    <?php endif; ?>
    <!-- NAVIGATION BAR (USING INCLUDE FUNC) W/LOGIN -->
    <?php
    include("login.php");
    ?>

    <div class="slider">
        <figure class="sliderFig">
            <div class="slide">
                <img src="Images/smartMirror2.webp" alt="">
            </div>
            <div class="slide">
                <img src="Images/tilesAd2.jpg" alt="">
            </div>
            <div class="slide">
                <img src="Images/fairdeal-banner2.webp" alt="">
            </div>
            <div class="slide">
                <img src="Images/dewaltPowerTool.png" alt="">
            </div>
        </figure>
    </div>

    <!-- SLIDER PROMOTIONS --> 
    <section class="ads swiper">
        <div class="image-wrapper">
            <ul class="image-list swiper-wrapper">

                <!-- THIS IS A TOTAL OF 3 SLIDER YAN MUNA -->
                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/electrical.webp" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge bathroom">Electrical</p>
                        <h2 class="image-title">Bathroom Electrical Wiring Setup</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
                        
                    </a>
                </li>

                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/powertools.jpg" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge tools">Power Tools</p>
                        <h2 class="image-title">Cordless Power Tools for Efficient Home Repairs</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
                        
                    </a>
                </li>

                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/paint.png" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge tiles">Paint</p>
                        <h2 class="image-title">Interior Wall Painting for Home Renovation</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
                       
                    </a>
                </li>

                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/Faucet.jpg" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge tiles">Plumbing Fixtures</p>
                        <h2 class="image-title">Modern Bathroom Plumbing Fixtures</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
                        
                    </a>
                </li>

                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/kitchen.jpg" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge tiles">Kitchen Fixtures</p>
                        <h2 class="image-title">Modern Stainless Steel Kitchen Fixtures</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
            
                    </a>
                </li>

                <li class="image-item swiper-slide">
                    <a href="ProductPage.php" class="image-link ">
                        <img src="Images/tiles.avif" alt="Bathroom Ad" class="SlideImage">
                        <p class="badge tiles">Tiles</p>
                        <h2 class="image-title">Modern Ceramic Tiles for Interior Design</h2>
                        <!-- THIS IS HOW YOU USE GOOGLE FONTS LINK-->
                    </a>
                </li>

    
            </ul>
            <div class="swiper-pagination"></div>
            <div class="swiper-slide-button swiper-button-prev"></div>
            <div class="swiper-slide-button swiper-button-next"></div>
        </div>
    </section>

    
    <!-- LINKING SWIPERJS SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- LINKING CUSTOM SCRIPT -->
    <script src="script.js"></script>

    <!-- Featured products -->
    <section class="productInfo"> 
    
        <figure>
            <img src="Images/smartMirror.webp" alt="Tiles Ads">
        </figure>

        <figure>
            <img src="Images/wallCladding.webp" alt="Tiles Ads">
        </figure>

        <figure>
            <img src="Images/sink.avif" alt="Tiles Ads">
        </figure>

        <h1 class="fProduct">Featured Products</h1>
    </section>

    <section class="productInfo"> 
        <figure>
            <img src="Images/toolsAds.jpg" alt="Tiles Ads">
        </figure>

        <figure>
            <img src="Images/tilesAds.jpeg" alt="Tiles Ads">
        </figure>

        <figure>
            <img src="Images/bathroomads.jpg" alt="Tiles Ads">
        </figure>

        <h1 class="fProduct">Latest Products</h1>
    </section>

    <!-- EMAIL -->


    <div class="form-wrapper">
    <div class="Form">
        <h1>Contact Us</h1>
        <form onsubmit="sendMail(event)">
            <input type="text" placeholder="Name" name="name" id="name" required>
            <input type="email" placeholder="Email" name="email" id="email" required>
            <input type="text" placeholder="Subject" name="subject" id="subject" required>
            <textarea placeholder="Message" name="message" id ="message" rows="4" required></textarea>
              <div class=btns>
              <button type="submit" id="submitBtn">Submit</button>
              <button type="reset" id="clearBtn">Clear</button>
              </div>
        </form>
    </div>
</div>



    <!-- FOOTER DITO LAGAY CONTACTS-->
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
            <a href="https://www.facebook.com/profile.php?id=100064037465546" target="_blank"><i class="fab fa-facebook-f"></i></a>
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