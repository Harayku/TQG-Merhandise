<header>
    <ul>
        <li class="logo"><a href="HomePage.php">TQG Merchandise Logo</a></li>
        <li class="nav"><a href="HomePage.php">HOME</a></li>
        <li class="dropdown">
            <a href="ProductPage.php" class="dropbtn">PRODUCTS</a>
            <div class="dropdown-content">
                <a href="ProductPage.php#Powertools">Powertools</a>
                <a href="ProductPage.php#Electricals">Electricals</a>
                <a href="ProductPage.php#Paints">Paints</a>
                <a href="ProductPage.php#PlumbingFixtures">Plumbing Fixtures</a>
                <a href="ProductPage.php#KitchenFixtures">Kitchen Fixtures</a>
            </div>
        </li>
        <li class="nav"><a href="LocationPage.php">LOCATION</a></li>
        <li class="nav"><a href="adminDashboard.php">ADMIN DASHBOARD</a></li>
    </ul>
    <div class="search-container">
        <form action="./SearchPage.php" method="get">
            <select name="filter" id="filter">
                <option value="all">All</option>
                <option value="Powertools" <?php if(isset($_GET['filter']) == 'Powertools'); ?>>Powertools</option>
                <option value="Electricals" <?php if(isset($_GET['filter']) == 'Electricals'); ?>>Electricals</option>
                <option value="Paints" <?php if(isset($_GET['filter']) == 'Paints'); ?>>Paints</option>
                <option value="PlumbingFixtures" <?php if(isset($_GET['filter']) == 'Plumbing'); ?>>Plumbing Fixtures</option>
                <option value="KitchenFixtures" <?php if(isset($_GET['filter']) == 'Kitchen'); ?>>Kitchen Fixtures</option>
            </select>
            <input type="text" placeholder="Search..." name="search">
            <button type="submit">Search</button>
        </form>
    </div>
    <div class="logout">
        <ul>
            <li class="nav"><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</header>