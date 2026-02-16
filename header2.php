<header class="main-header">
    <div class="header-container">

        <!-- LEFT: Logo + Mobile Menu -->
        <div class="header-left">
            <button class="menu-toggle" onclick="toggleMenu()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="/ballon" class="logo">
                <img src="images/ballon_logo.png" alt="Logo">
            </a>
        </div>

        <!-- CENTER: Search -->
        <div class="header-search">
            <form action="">
                <input type="text" placeholder="What are you celebrating?">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <!-- RIGHT: Actions -->
        <div class="header-right">

            <a href="help.php" class="header-item">
                <i class="fa-regular fa-circle-question"></i>
                <p>Help Center</p>
            </a>
            <a href="wishlist.php" class="header-item">
                <!-- <i class="fa-regular fa-circle-question"></i>
                  -->
                <i class="fa-regular fa-heart"></i>

                <p>Wishlist</p>
            </a>

            <a href="login.php" class="header-item">
                <i class="fa-regular fa-user"></i>
                <!-- <p>My Account</p> -->
                <p>Register</p>
            </a>



            <button class="city-btn">
                <i class="fa-solid fa-location-dot"></i>
                <span>Delhi NCR</span>
            </button>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <!-- <div class="mobile-menu" id="mobileMenu">
        <a href="help.php">
            <i class="fa-regular fa-circle-question"></i> Help Center
        </a>

        <a href="account.php">
            <i class="fa-regular fa-user"></i> My Account
        </a>

    </div> -->

    <!-- OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMenu()"></div>

    <!-- MOBILE SIDEBAR -->
    <div class="mobile-sidebar" id="mobileMenu">
        <div class="sidebar-header">
            <!-- <span>Menu</span> -->
            <a href="/ballon" class="logo">
                <img src="images/ballon_logo.png" alt="Logo">
            </a>
            <button onclick="toggleMenu()">✕</button>
        </div>

        <a href="help.php">
            <i class="fa-regular fa-circle-question"></i>
            Help Center
        </a>
        <a href="wishlist.php">
            <i class="fa-regular fa-heart"></i>
            wishlist
        </a>

        <a href="login.php">
            <i class="fa-regular fa-user"></i>
            Register
        </a>

        <!-- <button class="city-btn mobile-city">
            <i class="fa-solid fa-location-dot"></i>
            Delhi NCR
        </button> -->
    </div>

</header>

<script>
    function toggleMenu() {
        const sidebar = document.getElementById("mobileMenu");
        const overlay = document.getElementById("sidebarOverlay");

        sidebar.classList.toggle("active");
        overlay.style.display = sidebar.classList.contains("active") ? "block" : "none";
    }
</script>