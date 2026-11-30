
<?php

$currentSection = $_GET['section'] ?? 'dashboard';

?>

<aside class="dashboard-sidebar" id="dashboardSidebar">

    <div class="sidebar-brand">
        <a href="dashboard.php">
            BLOOMÉ<span>.</span>
        </a>

        <small>FLORIST MANAGEMENT</small>
    </div>

    <div class="sidebar-label">
        MAIN MENU
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php#overview"
           class="<?= $currentSection === 'dashboard' ? 'active' : '' ?>">
            <span>⌂</span> Dashboard
        </a>

        <a href="dashboard.php#products">
            <span>✿</span> Products
        </a>

        <a href="dashboard.php#categories">
            <span>❀</span> Categories
        </a>

    </nav>

    <div class="sidebar-label">
        ACCOUNT
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php#profile">
            <span>♙</span> My Profile
        </a>

        <a href="index.php">
            <span>⌂</span> Visit Website
        </a>

        <a href="logout.php" class="sidebar-logout">
            <span>↪</span> Logout
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-flower">✿</div>

        <strong>Bloom with us.</strong>

        <small>Every flower tells a story.</small>

    </div>

</aside>
