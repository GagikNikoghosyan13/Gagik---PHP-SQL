
<?php
$categories = [
    "All Products",
    "Electronics",
    "Computers",
    "Accessories",
    "Clothing",
    "Home & Living",
    "Sports"
];

$products = [
    [
        "name" => "Wireless Headphones",
        "price" => "49.99",
        "old_price" => "69.99",
        "category" => "Electronics",
        "icon" => "🎧",
        "badge" => "SALE"
    ],
    [
        "name" => "Smart Watch",
        "price" => "79.99",
        "old_price" => null,
        "category" => "Electronics",
        "icon" => "⌚",
        "badge" => "NEW"
    ],
    [
        "name" => "Gaming Laptop",
        "price" => "899.99",
        "old_price" => null,
        "category" => "Computers",
        "icon" => "💻",
        "badge" => null
    ],
    [
        "name" => "Digital Camera",
        "price" => "129.99",
        "old_price" => "159.99",
        "category" => "Electronics",
        "icon" => "📷",
        "badge" => "SALE"
    ],
    [
        "name" => "Travel Backpack",
        "price" => "34.99",
        "old_price" => null,
        "category" => "Accessories",
        "icon" => "🎒",
        "badge" => null
    ],
    [
        "name" => "Wireless Mouse",
        "price" => "19.99",
        "old_price" => null,
        "category" => "Computers",
        "icon" => "🖱️",
        "badge" => "NEW"
    ]
];
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BestCart - Online Shopping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="icon" type="image/png" href="/Gallery/favicon.png">

    <link rel="stylesheet" href="../Design/usersitedesign.css">

    <style>
        body {
            background-color: #f7f7f9;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: #f07818;
        }

        .navbar-brand:hover {
            color: #e56508;
        }

        .search-box {
            max-width: 550px;
        }

        .category-chip {
            border-radius: 30px;
            white-space: nowrap;
        }

        .category-chip.active {
            background-color: #f07818;
            border-color: #f07818;
            color: white;
        }

        .category-card {
            transition: 0.2s;
            cursor: pointer;
        }

        .category-card:hover,
        .product-card:hover {
            transform: translateY(-4px);
        }

        .category-icon {
            font-size: 38px;
        }

        .product-card {
            transition: 0.2s;
            overflow: hidden;
        }

        .product-image {
            height: 175px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f1f4;
            font-size: 75px;
        }

        .product-price {
            color: #e66d16;
            font-size: 19px;
            font-weight: 700;
        }

        .hero {
            background: linear-gradient(120deg, #251633, #49305c);
            color: white;
            border-radius: 16px;
        }

        .hero h1 {
            font-weight: 800;
        }

        .section-title {
            font-weight: 750;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-cart3"></i> BestCart
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-dark rounded-pill px-3" href="bclogin.php">
                        <i class="bi bi-person"></i> Sign In
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-dark rounded-pill px-3" href="bccreateacc.php">
                        <i class="bi bi-person"></i> Join
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-warning rounded-pill px-3" href="#">
                        <i class="bi bi-bag"></i> Cart
                        <span class="badge bg-dark">0</span>
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<main class="container py-4">

    <!-- SEARCH -->

    <div class="input-group input-group-lg search-box mx-auto mb-4">

        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-search"></i>
        </span>

        <input type="search" class="form-control border-start-0"
            placeholder="Search for products...">

        <button class="btn btn-warning px-4">
            Search
        </button>

    </div>


    <!-- CATEGORY CHIPS -->

    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-3">

        <?php foreach ($categories as $index => $category): ?>

            <button class="btn btn-outline-secondary category-chip <?= $index === 0 ? 'active' : '' ?>">
                <?= htmlspecialchars($category) ?>
            </button>

        <?php endforeach; ?>

    </div>


    <!-- HERO BANNER -->

    <section class="hero p-4 p-md-5 mb-5">

        <div class="row align-items-center">

            <div class="col-md-8">

                <span class="badge bg-warning text-dark mb-3">
                    BESTCART MARKETPLACE
                </span>

                <h1 class="display-5">
                    Find What You Need.
                    <br>
                    Get More for Less.
                </h1>

                <p class="text-white-50 mt-3">
                    Discover great products from different sellers
                    and find everything you need in one place.
                </p>

                <a href="#" class="btn btn-warning btn-lg mt-2">
                    Explore Products
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-4 text-center mt-4 mt-md-0">

                <i class="bi bi-cart-check-fill"
                    style="font-size: 130px; color: #ffad42;"></i>

            </div>

        </div>

    </section>


    <!-- FEATURED CATEGORIES -->

    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="section-title">Featured Categories</h3>

            <a href="viewcatg.php" class="text-decoration-none">
                View All <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="row g-3">

            <?php
            $featured = [
                ["Electronics", "bi-phone", "bg-primary-subtle"],
                ["Computers", "bi-laptop", "bg-success-subtle"],
                ["Accessories", "bi-headphones", "bg-warning-subtle"],
                ["Clothing", "bi-bag", "bg-danger-subtle"],
                ["Home & Living", "bi-house", "bg-info-subtle"],
                ["Sports", "bi-dribbble", "bg-secondary-subtle"]
            ];
            ?>

            <?php foreach ($featured as $category): ?>

                <div class="col-6 col-md-4 col-lg-2">

                    <div class="card category-card border-0 shadow-sm h-100 text-center">

                        <div class="card-body py-4">

                            <div class="category-icon mb-3">
                                <i class="bi <?= $category[1] ?>"></i>
                            </div>

                            <h6 class="mb-0">
                                <?= htmlspecialchars($category[0]) ?>
                            </h6>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- PRODUCTS -->

    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="section-title">Popular Products</h3>

            <a href="viewpopular.php" class="text-decoration-none">
                View All <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="row g-3">

            <?php foreach ($products as $product): ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="card product-card border-0 shadow-sm h-100">

                        <div class="product-image position-relative">

                            <?= $product["icon"] ?>

                            <?php if ($product["badge"]): ?>

                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                    <?= htmlspecialchars($product["badge"]) ?>
                                </span>

                            <?php endif; ?>

                            <button class="btn btn-light rounded-circle position-absolute top-0 end-0 m-2">
                                <i class="bi bi-heart"></i>
                            </button>

                        </div>

                        <div class="card-body">

                            <small class="text-secondary">
                                <?= htmlspecialchars($product["category"]) ?>
                            </small>

                            <h6 class="mt-1">
                                <?= htmlspecialchars($product["name"]) ?>
                            </h6>

                            <div class="d-flex align-items-center gap-2 mb-3">

                                <span class="product-price">
                                    $<?= htmlspecialchars($product["price"]) ?>
                                </span>

                                <?php if ($product["old_price"]): ?>

                                    <small class="text-secondary text-decoration-line-through">
                                        $<?= htmlspecialchars($product["old_price"]) ?>
                                    </small>

                                <?php endif; ?>

                            </div>

                            <button class="btn btn-warning w-100">
                                <i class="bi bi-cart-plus"></i>
                                Add to Cart
                            </button>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</main>


<!-- FOOTER -->

<footer class="bg-dark text-white py-4 mt-5">

    <div class="container text-center">

        <h4 class="fw-bold text-warning">BestCart</h4>

        <p class="text-white-50 mb-2">
            Your marketplace. Your choice.
        </p>

        <small class="text-white-50">
            &copy; <?= date("Y") ?> BestCart. All rights reserved.
        </small>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
