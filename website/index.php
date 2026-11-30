
<?php
session_start();

require_once "../config/database.php";

// Mengambil seluruh produk dari database
$query = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $query->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BLOOMÉ FLORIST | Every Flower Tells a Story</title>

    <!-- Bootstrap CSS -->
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


    <!-- HERO SECTION -->

    <section class="hero-section">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6 hero-content">

                    <span class="hero-label">
                        ✿ FLOWERS FOR EVERY MOMENT
                    </span>

                    <h1>
                        Say It With
                        <span>Flowers.</span>
                    </h1>

                    <p>
                        Beautiful flowers, thoughtfully arranged.
                        Make every special moment unforgettable
                        with our handcrafted floral collections.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">

                        <a href="#koleksi" class="btn btn-bloom btn-lg">
                            Explore Collection
                        </a>

                        <a href="#tentang" class="btn btn-outline-bloom btn-lg">
                            Discover More
                        </a>

                    </div>

                    <div class="hero-stat">

                        <div>
                            <h4>100+</h4>
                            <span>Happy Moments</span>
                        </div>

                        <div>
                            <h4>50+</h4>
                            <span>Flower Designs</span>
                        </div>

                        <div>
                            <h4>100%</h4>
                            <span>Fresh Flowers</span>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="hero-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=1000"
                            alt="Beautiful Flower Bouquet"
                            class="hero-image"
                        >

                        <div class="hero-floating-card">

                            <span>✿</span>

                            <div>
                                <strong>Made With Love</strong>
                                <small>For your special moments</small>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CATEGORY SECTION -->

    <section class="category-section">

        <div class="container">

            <div class="section-heading text-center">

                <span>OUR CATEGORIES</span>

                <h2>Flowers For Every Occasion</h2>

                <p>
                    Find the perfect flowers for every beautiful moment.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-6 col-md-3">

                    <a href="#koleksi" class="category-card">

                        <img src="https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=500"
                             alt="Roses">

                        <h5>Rose Bouquet</h5>

                    </a>

                </div>

                <div class="col-6 col-md-3">

                    <a href="#koleksi" class="category-card">

                        <img src="https://images.unsplash.com/photo-1597848212624-e6c3c7b4e0c7?w=500"
                             alt="Sunflowers">

                        <h5>Sunflower</h5>

                    </a>

                </div>

                <div class="col-6 col-md-3">

                    <a href="#koleksi" class="category-card">

                        <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=500"
                             alt="Lily">

                        <h5>Lily Flowers</h5>

                    </a>

                </div>

                <div class="col-6 col-md-3">

                    <a href="#koleksi" class="category-card">

                        <img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=500"
                             alt="Tulips">

                        <h5>Tulip Bouquet</h5>

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- PRODUCT SECTION -->

    <section class="product-section" id="koleksi">

        <div class="container">

            <div class="section-heading text-center">

                <span>OUR COLLECTION</span>

                <h2>Our Beautiful Flowers</h2>

                <p>
                    Handpicked flowers, specially arranged for you.
                </p>

            </div>

            <div class="row g-4">

                <?php if (count($products) > 0): ?>

                    <?php foreach ($products as $product): ?>

                        <div class="col-6 col-md-4">

                            <div class="product-card">

                                <div class="product-image-wrapper">

                                    <img
                                        src="<?= htmlspecialchars($product['image'] ?: 'https://placehold.co/600x600?text=Flower') ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                        class="product-image"
                                    >

                                    <span class="product-badge">
                                        Fresh Flowers
                                    </span>

                                </div>

                                <div class="product-info">

                                    <span class="product-category">
                                        <?= htmlspecialchars($product['category']) ?>
                                    </span>

                                    <h5>
                                        <?= htmlspecialchars($product['name']) ?>
                                    </h5>

                                    <div class="product-bottom">

                                        <strong>
                                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                        </strong>

                                        <a href="detail.php?id=<?= (int)$product['id'] ?>"
                                           class="product-button">
                                            View Details
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12 text-center">
                        <p>Belum ada produk yang tersedia.</p>
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->

    <section class="about-section" id="tentang">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <img
                        src="https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=1000"
                        alt="Florist Flower Arrangement"
                        class="about-image"
                    >

                </div>

                <div class="col-lg-6">

                    <div class="about-content">

                        <span>ABOUT BLOOMÉ</span>

                        <h2>
                            Bringing Happiness
                            Through Flowers.
                        </h2>

                        <p>
                            BLOOMÉ FLORIST is a flower boutique
                            dedicated to creating beautiful floral
                            arrangements for every special occasion.
                        </p>

                        <p>
                            We believe every flower carries a
                            meaningful message. From romantic roses
                            to cheerful sunflowers, every bouquet
                            is carefully arranged with love.
                        </p>

                        <a href="#koleksi" class="btn btn-bloom">
                            Discover Our Collection
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA SECTION -->

    <section class="cta-section">

        <div class="container text-center">

            <span>MAKE EVERY MOMENT SPECIAL</span>

            <h2>
                A Little Flower Can Make<br>
                A Big Difference.
            </h2>

            <a href="#koleksi" class="btn btn-light btn-lg mt-3">
                Explore Our Flowers
            </a>

        </div>

    </section>


    <!-- FOOTER -->

    <?php include "includes/footer.php"; ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="../assets/js/script.js"></script>

</body>

</html>
