<?php
session_start();
?>
<html>
<head>
    <title>Contact</title>

    <link rel="Stylesheet" href="Style.css">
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
        <figure>
            <figcaption>THIS IS SECTION FOR IMAGES OR ADS</figcaption>
        </figure>
    </section>

    <footer>THIS IS THE FOOTER</footer>
</body>
</html>