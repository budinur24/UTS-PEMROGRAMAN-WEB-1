
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

    <div class="container py-2">

        <a class="navbar-brand brand-logo" href="index.php">
            BLOOMÉ<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto gap-lg-4">

                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#koleksi">Our Collection</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#tentang">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#kontak">Contact</a>
                </li>

            </ul>


            <div class="d-flex gap-2 align-items-center mt-3 mt-lg-0">

                <?php if ($isLoggedIn): ?>

                    <span class="small fw-semibold">
                        Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>

                    <a href="dashboard.php"
                       class="btn btn-bloom">
                        Dashboard
                    </a>

                    <a href="logout.php"
                       class="btn btn-outline-bloom">
                        Logout
                    </a>

                <?php else: ?>

                    <a href="login.php"
                       class="btn btn-outline-bloom">
                        Login
                    </a>

                    <a href="register.php"
                       class="btn btn-bloom">
                        Register
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</nav>
