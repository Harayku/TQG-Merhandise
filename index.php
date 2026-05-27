<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="logoStyle.css">
    <link rel="icon" href="Images/LOGOREFINED2.png" type="image/png">
</head>
<body>
    <!-- Intro screen with logo -->
    <div class="intro-container">
        <div class="logo-container">
            <img src="Images/LOGOREFINED2.png" alt="Company Logo" class="logo">
            <h1 class="company-name">TQG MERCHANDISING CORPORATION</h1>
        </div>
    </div>
  
    <div class="page-transition"></div>

    <div class="main-content"></div>
    
    <script>
        // Timing for the animations
        setTimeout(() => {
            // Start slide-up animation after showing logo
            document.querySelector('.intro-container').style.animation = 'slideUp 1s ease-out forwards';
            
            // Start slide-in animation for main content
            document.querySelector('.main-content').style.animation = 'slideIn .5s ease-out forwards';
            
            // Redirect after animation completes
            setTimeout(() => {
                window.location.href = "HomePage.php";
            }, 700);// Transition duration before redirecting it into the home page
        }, 3000);//Duration for the logo to be displayed before the transition
    </script>
</body>
</html>