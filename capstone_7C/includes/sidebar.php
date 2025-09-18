<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/capstone_7c/assets/css/sidebar.css">
</head>
<body>
    <header class="header-line"> </header>
        <div class="header-left">
            <!-- Closed menu (hamburger, top-left) -->
            <div class="menu-toggle menu-closed" id="menuToggleHeader">
                <i class='bx bx-menu'></i>
            </div>
        </div>

    <nav class="sidebar">
        <header>
            <div class="image-text">
                <span><img src="/capstone_7c/assets/images/egames_logo.png" alt="logo"></span>
                <div class="text header-text">
                    <span class="name">Dispenser</span>
                    <span class="profession">Machine</span>
                </div>
            </div>

            <!-- Open menu (X button inside sidebar, top-right) -->
            <div class="menu-toggle menu-open" id="menuToggleSidebar">
                <i class='bx bx-x'></i>
            </div>
        </header>

        <div class="menu-bar">
            <ul class="menu-links">
                <li class="nav-links">
                    <a href="/capstone_7c/pages/dashboard.php">
                        <i class='bx bx-home-alt icon'></i>
                        <span class="text nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-links">
                    <a href="/capstone_7c/pages/analytics.php">
                        <i class='bx bx-line-chart icon'></i>
                        <span class="text nav-text">Analytics</span>
                    </a>
                </li>
                <li class="nav-links">
                    <a href="/capstone_7c/pages/records.php">
                        <i class='bx bx-archive icon'></i>
                        <span class="text nav-text">Records</span>
                    </a>
                </li>
                <li class="nav-links">
                    <a href="/capstone_7c/pages/settings/settings.php">
                        <i class='bx bx-cog icon'></i>
                        <span class="text nav-text">Settings</span>
                    </a>
                </li>
            </ul>

            <ul class="bottom-content">
                <li>
                    <a href="/capstone_7c/includes/logout.php">
                        <i class='bx bx-log-out icon'></i>
                        <span class="text nav-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <script src="/capstone_7c/assets/js/sidebar.js"></script>
    
</body>
</html>
