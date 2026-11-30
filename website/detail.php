
<?php
session_start();

require_once "../config/database.php";

// Mengambil ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validasi ID
if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Mengambil data produk berdasarkan ID
$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id = :id"
);

$stmt->execute([
    ':id' => $id
]);

$product = $stmt->fetch();

// Jika produk tidak ditemukan
if (!$product) {
    http_response_code(404);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $product
            ? htmlspecialchars($product['name'])
            : 'Produk Tidak Ditemukan' ?>
        | BLOOMÉ FLORIST
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <!-- NAVBAR -->

    <?php include "includes/navbar.php"; ?>


    <?php if ($product): ?>

        <!-- BREADCRUMB -->

        <section class="detail-breadcrumb">

            <div class="container">

                <a href="index.php">Home</a>

                <span>/</span>

                <a href="index.php#koleksi">Collection</a>

                <span>/</span>

                <strong>
                    <?= htmlspecialchars($product['name']) ?>
                </strong>

            </div>

        </section>


        <!-- PRODUCT DETAIL -->

        <section class="detail-section">

            <div class="container">

                <div class="row g-5 align-items-center">

                    <!-- PRODUCT IMAGE -->

                    <div class="col-lg-6">

                        <div class="detail-image-wrapper">

                            <img
                                src="<?= htmlspecialchars(
                                    $product['image'] ?: 'https://placehold.co/800x800?text=Flower'
                                ) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="detail-image"
                            >

                            <span class="detail-image-label">
                                BLOOMÉ COLLECTION
                            </span>

                        </div>

                    </div>


                    <!-- PRODUCT INFORMATION -->

                    <div class="col-lg-6">

                        <div class="detail-content">

                            <span class="detail-category">

                                <?= htmlspecialchars($product['category']) ?>

                            </span>

                            <h1>

                                <?= htmlspecialchars($product['name']) ?>

                            </h1>

                            <h2 class="detail-price">

                                Rp <?= number_format(
                                    $product['price'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </h2>

                            <div class="detail-divider"></div>

                            <h5>Product Description</h5>

                            <p class="detail-description">

                                <?= nl2br(
                                    htmlspecialchars(
                                        $product['description'] ?? ''
                                    )
                                ) ?>

                            </p>

                            <div class="detail-stock">

                                <span>Availability</span>

                                <?php if ($product['stock'] > 0): ?>

                                    <strong class="stock-available">
                                        <i class="stock-dot"></i>
                                        Available
                                    </strong>

                                <?php else: ?>

                                    <strong class="stock-empty">
                                        Out of Stock
                                    </strong>

                                <?php endif; ?>

                            </div>

                            <div class="detail-stock">

                                <span>Remaining Stock</span>

                                <strong>
                                    <?= (int)$product['stock'] ?> pcs
                                </strong>

                            </div>

                            <div class="detail-divider"></div>

                            <div class="detail-actions">

                                <a href="index.php#koleksi"
                                   class="btn btn-outline-bloom">

                                    ← Back to Collection

                                </a>

                                <a href="login.php"
                                   class="btn btn-bloom">

                                    Get Started

                                </a>

                            </div>

                            <div class="detail-note">

                                ✿ Carefully arranged with love by BLOOMÉ.

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


    <?php else: ?>

        <!-- PRODUCT NOT FOUND -->

        <section class="not-found-section">

            <div class="container text-center">

                <div class="not-found-icon">✿</div>

                <h2>Oops! Flower Not Found</h2>

                <p>
                    Maaf, produk yang kamu cari tidak ditemukan.
                </p>

                <a href="index.php" class="btn btn-bloom">
                    Back to Homepage
                </a>

            </div>

        </section>

    <?php endif; ?>


    <!-- FOOTER -->

    <?php include "includes/footer.php"; ?>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
