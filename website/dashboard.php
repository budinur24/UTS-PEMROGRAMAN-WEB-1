
<?php

session_start();

require_once "../config/database.php";

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Statistik toko
$totalProducts = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalCategories = $pdo->query(
    "SELECT COUNT(DISTINCT category) FROM products"
)->fetchColumn();

$totalStock = $pdo->query(
    "SELECT COALESCE(SUM(stock), 0) FROM products"
)->fetchColumn();

$lowStock = $pdo->query(
    "SELECT COUNT(*) FROM products WHERE stock <= 5"
)->fetchColumn();

// Data produk
$products = $pdo->query(
    "SELECT * FROM products ORDER BY id DESC"
)->fetchAll();

// Data kategori
$categories = $pdo->query(
    "SELECT category, COUNT(*) AS total_products,
     SUM(stock) AS total_stock
     FROM products
     GROUP BY category
     ORDER BY category ASC"
)->fetchAll();

// Informasi pengguna
$userStmt = $pdo->prepare(
    "SELECT name, email, created_at FROM users WHERE id = :id"
);

$userStmt->execute([
    ':id' => $_SESSION['user_id']
]);

$user = $userStmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | BLOOMÉ FLORIST</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body class="admin-body">

    <div class="admin-layout">

        <!-- SIDEBAR -->

        <?php include "includes/sidebar.php"; ?>


        <!-- MAIN CONTENT -->

        <main class="admin-main">

            <header class="admin-topbar">

                <button class="sidebar-toggle"
                        id="sidebarToggle"
                        type="button">
                    ☰
                </button>

                <div>
                    <span class="topbar-subtitle">
                        BLOOMÉ FLORIST MANAGEMENT
                    </span>

                    <h5>Dashboard Overview</h5>
                </div>

                <div class="topbar-user">

                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>

                    <div class="user-info">
                        <strong>
                            <?= htmlspecialchars($user['name']) ?>
                        </strong>

                        <small>Customer Account</small>
                    </div>

                </div>

            </header>


            <div class="admin-content" id="overview">

                <!-- WELCOME -->

                <section class="admin-welcome">

                    <div>

                        <span>WELCOME BACK</span>

                        <h1>
                            Hello,
                            <?= htmlspecialchars($user['name']) ?>!
                        </h1>

                        <p>
                            Here's what's happening at BLOOMÉ FLORIST today.
                        </p>

                    </div>

                    <a href="index.php"
                       class="btn btn-bloom">
                        Visit Website ↗
                    </a>

                </section>


                <!-- STATISTICS -->

                <section class="row g-4 mb-4">

                    <div class="col-6 col-xl-3">

                        <div class="admin-stat-card">

                            <div class="stat-icon pink-icon">✿</div>

                            <span>Total Products</span>

                            <h2><?= (int)$totalProducts ?></h2>

                            <small>Registered products</small>

                        </div>

                    </div>


                    <div class="col-6 col-xl-3">

                        <div class="admin-stat-card">

                            <div class="stat-icon purple-icon">❀</div>

                            <span>Categories</span>

                            <h2><?= (int)$totalCategories ?></h2>

                            <small>Product categories</small>

                        </div>

                    </div>


                    <div class="col-6 col-xl-3">

                        <div class="admin-stat-card">

                            <div class="stat-icon green-icon">♧</div>

                            <span>Total Stock</span>

                            <h2><?= number_format($totalStock) ?></h2>

                            <small>Available flower items</small>

                        </div>

                    </div>


                    <div class="col-6 col-xl-3">

                        <div class="admin-stat-card">

                            <div class="stat-icon orange-icon">!</div>

                            <span>Low Stock</span>

                            <h2><?= (int)$lowStock ?></h2>

                            <small>Products with stock ≤ 5</small>

                        </div>

                    </div>

                </section>


                <!-- PRODUCT TABLE -->

                <section class="admin-panel mb-4"
                         id="products">

                    <div class="panel-heading">

                        <div>
                            <span>PRODUCT MANAGEMENT</span>
                            <h3>Our Products</h3>
                        </div>

                        <span class="panel-count">
                            <?= count($products) ?> Products
                        </span>

                    </div>


                    <div class="table-responsive">

                        <table class="table admin-table">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($products as $product): ?>

                                    <tr>

                                        <td>
                                            #<?= (int)$product['id'] ?>
                                        </td>

                                        <td>
                                            <div class="admin-product-name">

                                                <img
                                                    src="<?= htmlspecialchars(
                                                        $product['image'] ?: 'https://placehold.co/100x100?text=Flower'
                                                    ) ?>"
                                                    alt="Product"
                                                >

                                                <strong>
                                                    <?= htmlspecialchars($product['name']) ?>
                                                </strong>

                                            </div>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($product['category']) ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                $product['price'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= (int)$product['stock'] ?>
                                        </td>

                                        <td>

                                            <?php if ($product['stock'] > 5): ?>

                                                <span class="status-badge status-available">
                                                    Available
                                                </span>

                                            <?php elseif ($product['stock'] > 0): ?>

                                                <span class="status-badge status-low">
                                                    Low Stock
                                                </span>

                                            <?php else: ?>

                                                <span class="status-badge status-empty">
                                                    Out of Stock
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>


                                <?php if (count($products) === 0): ?>

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada produk.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </section>


                <!-- CATEGORY TABLE -->

                <section class="admin-panel mb-4"
                         id="categories">

                    <div class="panel-heading">

                        <div>
                            <span>PRODUCT CLASSIFICATION</span>
                            <h3>Flower Categories</h3>
                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table admin-table">

                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Total Products</th>
                                    <th>Total Stock</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($categories as $category): ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($category['category']) ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?= (int)$category['total_products'] ?>
                                        </td>

                                        <td>
                                            <?= (int)$category['total_stock'] ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </section>


                <!-- PROFILE -->

                <section class="admin-panel profile-panel"
                         id="profile">

                    <div class="panel-heading">

                        <div>
                            <span>ACCOUNT INFORMATION</span>
                            <h3>My Profile</h3>
                        </div>

                    </div>

                    <div class="profile-information">

                        <div class="profile-avatar">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>

                        <div>

                            <h5>
                                <?= htmlspecialchars($user['name']) ?>
                            </h5>

                            <p>
                                <?= htmlspecialchars($user['email']) ?>
                            </p>

                            <small>
                                Member since
                                <?= date('d F Y', strtotime($user['created_at'])) ?>
                            </small>

                        </div>

                    </div>

                </section>


                <footer class="admin-footer">

                    &copy; <?= date('Y') ?> BLOOMÉ FLORIST.
                    All Rights Reserved.

                </footer>

            </div>

        </main>

    </div>


    <script src="../assets/js/script.js"></script>

</body>

</html>
