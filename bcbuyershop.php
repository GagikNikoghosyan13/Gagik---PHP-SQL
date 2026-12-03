<?php
session_start();

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: bclogin.php");
    exit;
}

// Only buyers can access this page.
if ($_SESSION["role"] !== "user") {
    header("Location: bclogin.php");
    exit;
}

$username = htmlspecialchars(
    $_SESSION["username"] ?? "Buyer",
    ENT_QUOTES,
    "UTF-8"
);

// Main marketplace categories from category_types (individual subcategories are not included).
$categories = [
    ["name" => "Electronics", "slug" => "electronics", "icon" => "bi-cpu"],
    ["name" => "Vehicles", "slug" => "vehicles", "icon" => "bi-car-front"],
    ["name" => "Fashion & Clothing", "slug" => "fashion-clothing", "icon" => "bi bi-person-walking"],
    ["name" => "Accessories", "slug" => "accessories", "icon" => "bi-handbag"],
    ["name" => "Home & Living", "slug" => "home-living", "icon" => "bi-house"],
    ["name" => "Furniture", "slug" => "furniture", "icon" => "bi-lamp"],
    ["name" => "Sports & Outdoors", "slug" => "sports-outdoors", "icon" => "bi-dribbble"],
    ["name" => "Beauty & Personal Care", "slug" => "beauty-personal-care", "icon" => "bi-stars"],
    ["name" => "Health & Wellness", "slug" => "health-wellness", "icon" => "bi-heart-pulse"],
    ["name" => "Books & Education", "slug" => "books-education", "icon" => "bi-book"],
    ["name" => "Toys & Games", "slug" => "toys-games", "icon" => "bi-controller"],
    ["name" => "Baby & Kids", "slug" => "baby-kids", "icon" => "bi-balloon"],
    ["name" => "Jewelry & Watches", "slug" => "jewelry-watches", "icon" => "bi-gem"],
    ["name" => "Gaming", "slug" => "gaming", "icon" => "bi-controller"],
    ["name" => "Office & School", "slug" => "office-school", "icon" => "bi-briefcase"],
    ["name" => "Tools & Hardware", "slug" => "tools-hardware", "icon" => "bi-tools"],
    ["name" => "Garden & Outdoor Living", "slug" => "garden-outdoor", "icon" => "bi-flower1"],
    ["name" => "Food & Beverages", "slug" => "food-beverages", "icon" => "bi-cup-hot"],
    ["name" => "Pet Supplies", "slug" => "pet-supplies", "icon" => "bi-heart"],
    ["name" => "Art & Crafts", "slug" => "art-crafts", "icon" => "bi-palette"],
    ["name" => "Music & Instruments", "slug" => "music-instruments", "icon" => "bi-music-note"],
    ["name" => "Cameras & Photography", "slug" => "cameras-photography", "icon" => "bi-camera"],
    ["name" => "Travel & Luggage", "slug" => "travel-luggage", "icon" => "bi-suitcase"],
    ["name" => "Collectibles & Memorabilia", "slug" => "collectibles-memorabilia", "icon" => "bi-trophy"],
    ["name" => "Industrial & Business", "slug" => "industrial-business", "icon" => "bi-building"],
    ["name" => "Construction & Renovation", "slug" => "construction-renovation", "icon" => "bi-hammer"],
    ["name" => "Real Estate", "slug" => "real-estate", "icon" => "bi-buildings"],
    ["name" => "Musical Media & Entertainment", "slug" => "media-entertainment", "icon" => "bi-film"],
    ["name" => "Events & Seasonal", "slug" => "events-seasonal", "icon" => "bi-calendar-event"],
    ["name" => "Other", "slug" => "other", "icon" => "bi-grid"],
];

$selectedCategorySlug = trim($_GET["category"] ?? "");
$selectedCategory = "All Products";

foreach ($categories as $category) {
    if ($category["slug"] === $selectedCategorySlug) {
        $selectedCategory = $category["name"];
        break;
    }
}

// Ignore category values that do not match one of the main category slugs.
if ($selectedCategory === "All Products") {
    $selectedCategorySlug = "";
}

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

$searchTerm = trim($_GET["q"] ?? "");

// Filter the temporary sample products by search and selected main category.
$visibleProducts = array_filter($products, function ($product) use ($searchTerm, $selectedCategorySlug, $selectedCategory) {
    $matchesSearch = $searchTerm === ""
        || stripos($product["name"], $searchTerm) !== false
        || stripos($product["category"], $searchTerm) !== false;

    $matchesCategory = $selectedCategorySlug === ""
        || $product["category"] === $selectedCategory;

    return $matchesSearch && $matchesCategory;
});
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Shop | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../Design/usersitedesign.css">
    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">

    <style>
        /* Keep the buyer dashboard's existing colors and visual style. */
        .bc-shop-page {
            padding-bottom: 30px;
        }

        .bc-shop-navbar .nav-link.active {
            color: #168052;
        }

        .bc-shop-layout {
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        /* SIDEBAR */
        .bc-shop-sidebar-card {
            background: #fff;
            border: 1px solid #e5ebe7;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .bc-shop-sidebar-heading {
            padding: 15px 17px;
            border-bottom: 1px solid #e9eeeb;
            font-size: 15px;
            font-weight: 800;
            color: #26352d;
        }

        .bc-shop-category-list,
        .bc-shop-brand-list {
            list-style: none;
            padding: 8px 0;
            margin: 0;
        }

        .bc-shop-category-list a,
        .bc-shop-brand-list a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 17px;
            color: #46564c;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .bc-shop-category-list a:hover,
        .bc-shop-brand-list a:hover,
        .bc-shop-category-list a.active {
            color: #176b45;
            background: #edf6f0;
        }

        .bc-shop-category-list a.active {
            font-weight: 700;
        }

        .bc-shop-category-list i {
            color: #8a9a90;
        }

        .bc-shop-sidebar-note {
            padding: 17px;
            color: #718077;
            font-size: 13px;
            line-height: 1.6;
        }

        .bc-shop-promo {
            background: linear-gradient(135deg, #125b3b, #21865a);
            color: #fff;
            padding: 22px 18px;
            border-radius: 15px;
        }

        .bc-shop-promo i {
            font-size: 30px;
            color: #ffad42;
        }

        .bc-shop-promo h5 {
            font-weight: 800;
            margin-top: 12px;
        }

        .bc-shop-promo p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            line-height: 1.6;
        }

        .bc-shop-promo a {
            background: #ffad42;
            color: #251633;
            border: 0;
            border-radius: 9px;
            font-weight: 700;
        }

        /* MAIN SHOP AREA */
        .bc-shop-main {
            min-width: 0;
        }

        .bc-shop-hero {
            background: linear-gradient(120deg, #125b3b, #21865a);
            color: white;
            border-radius: 20px;
            padding: 38px 35px;
            box-shadow: 0 8px 25px rgba(20, 80, 50, 0.12);
            margin-bottom: 27px;
            overflow: hidden;
        }

        .bc-shop-hero h1 {
            font-size: clamp(26px, 3.2vw, 38px);
            font-weight: 800;
            margin: 10px 0;
        }

        .bc-shop-hero p {
            max-width: 560px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 18px;
        }

        .bc-shop-hero .bc-shop-hero-icon {
            font-size: 105px;
            color: #ffad42;
        }

        .bc-shop-hero .btn {
            background: #ffad42;
            border: 1px solid #ffad42;
            color: #251633;
            border-radius: 9px;
            padding: 10px 18px;
            font-weight: 750;
        }

        .bc-shop-hero .btn:hover {
            background: #f39a2a;
            border-color: #f39a2a;
        }

        /* SEARCH */
        .bc-shop-search {
            max-width: 620px;
            margin: 0 auto 25px;
        }

        .bc-shop-search .form-control,
        .bc-shop-search .input-group-text {
            border-color: #dfe7e2;
            background: #fff;
        }

        .bc-shop-search .btn {
            background: #187c50;
            border-color: #187c50;
            color: #fff;
            font-weight: 700;
        }

        .bc-shop-search .btn:hover {
            background: #105e3b;
            border-color: #105e3b;
        }

        /* FEATURED CATEGORY CARDS */
        .bc-shop-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 8px 0 16px;
        }

        .bc-shop-section-heading h2 {
            font-size: 23px;
            font-weight: 800;
            margin: 0;
            color: #26352d;
        }

        .bc-shop-section-heading a {
            color: #176b45;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .bc-shop-category-card {
            background: #fff;
            border: 1px solid #e5ebe7;
            border-radius: 15px;
            height: 100%;
            text-align: center;
            text-decoration: none;
            color: #26352d;
            transition: 0.2s;
            display: block;
            padding: 18px 10px;
        }

        .bc-shop-category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(30, 70, 45, 0.08);
            border-color: #b8d8c5;
            color: #176b45;
        }

        .bc-shop-category-icon {
            width: 65px;
            height: 65px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 29px;
        }

        .bc-shop-category-card h3 {
            font-size: 14px;
            font-weight: 750;
            margin: 0;
        }

        /* PRODUCT CARDS */
        .bc-shop-product-card {
            background: #fff;
            border: 1px solid #e5ebe7;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: 0.2s;
        }

        .bc-shop-product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(30, 70, 45, 0.08);
        }

        .bc-shop-product-image {
            height: 175px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f1f4;
            font-size: 75px;
            position: relative;
        }

        .bc-shop-product-image .badge {
            position: absolute;
            top: 12px;
            left: 12px;
        }

        .bc-shop-wishlist {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #46564c;
        }

        .bc-shop-product-info {
            padding: 16px;
        }

        .bc-shop-product-category {
            color: #718077;
            font-size: 12px;
        }

        .bc-shop-product-name {
            font-size: 15px;
            font-weight: 750;
            margin: 5px 0 10px;
            color: #26352d;
        }

        .bc-shop-product-price {
            color: #e66d16;
            font-size: 19px;
            font-weight: 800;
        }

        .bc-shop-old-price {
            color: #89938d;
            font-size: 13px;
            text-decoration: line-through;
        }

        .bc-shop-add-cart {
            width: 100%;
            margin-top: 13px;
            background: #ffad42;
            border: 1px solid #ffad42;
            color: #251633;
            border-radius: 9px;
            padding: 9px 12px;
            font-weight: 750;
        }

        .bc-shop-add-cart:hover {
            background: #f39a2a;
            border-color: #f39a2a;
        }

        .bc-shop-no-products {
            background: #fff;
            border: 1px solid #e5ebe7;
            border-radius: 15px;
            padding: 35px 20px;
            text-align: center;
            color: #718077;
        }

        /* MOBILE */
        @media (max-width: 991.98px) {
            .bc-shop-layout {
                grid-template-columns: 210px minmax(0, 1fr);
                gap: 16px;
            }

            .bc-shop-hero {
                padding: 30px 25px;
            }

            .bc-shop-hero .bc-shop-hero-icon {
                font-size: 78px;
            }
        }

        @media (max-width: 767.98px) {
            .bc-shop-layout {
                grid-template-columns: 1fr;
            }

            .bc-shop-sidebar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .bc-shop-sidebar-card,
            .bc-shop-promo {
                margin-bottom: 0;
            }

            .bc-shop-category-sidebar {
                grid-column: 1 / -1;
            }

            .bc-shop-hero {
                padding: 28px 22px;
            }

            .bc-shop-hero .bc-shop-hero-icon {
                font-size: 65px;
            }
        }

        @media (max-width: 480px) {
            .bc-shop-sidebar {
                grid-template-columns: 1fr;
            }

            .bc-shop-category-sidebar {
                grid-column: auto;
            }

            .bc-shop-hero .bc-shop-hero-icon {
                display: none;
            }

            .bc-shop-section-heading h2 {
                font-size: 20px;
            }

            .bc-shop-product-image {
                height: 135px;
                font-size: 60px;
            }
        }
    </style>
</head>

<body class="bc-dashboard-page">

<!-- THE SAME NAVBAR USED ON THE BUYER DASHBOARD -->
<nav class="navbar navbar-expand-lg bc-main-navbar bc-shop-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand bc-brand" href="bcbuyerdashboard.php#home">
            BestCart
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#buyerNavbar"
            aria-controls="buyerNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="buyerNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="bcbuyerdashboard.php#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcbuyerdashboard.php#dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="bcbuyershop.php">Buy</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcbuyerdashboard.php#profile">Profile</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcbuyerdashboard.php#cart">Cart</a>
                </li>
            </ul>

            <div class="bc-navbar-account">
                <span>Hello, <?php echo $username; ?></span>
                <a href="bclogout.php" class="bc-logout-link">Log Out</a>
            </div>

        </div>
    </div>
</nav>

<main class="container-fluid px-3 px-lg-4 py-4 bc-shop-page">

    <div class="bc-shop-layout">

        <!-- SIDEBAR -->
        <aside class="bc-shop-sidebar">

            <section class="bc-shop-sidebar-card bc-shop-category-sidebar">
                <div class="bc-shop-sidebar-heading">
                    <i class="bi bi-grid me-2"></i>Categories
                </div>

                <ul class="bc-shop-category-list">
                    <li>
                        <a
                            href="bcbuyershop.php#products"
                            class="<?php echo $selectedCategorySlug === "" ? 'active' : ''; ?>"
                        >
                            <span>All Products</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>

                    <?php foreach ($categories as $category): ?>
                        <li>
                            <a
                                href="bcbuyershop.php?category=<?php echo urlencode($category["slug"]); ?>#products"
                                class="<?php echo $selectedCategorySlug === $category["slug"] ? 'active' : ''; ?>"
                            >
                                <span><?php echo htmlspecialchars($category["name"], ENT_QUOTES, "UTF-8"); ?></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="bc-shop-sidebar-card">
                <div class="bc-shop-sidebar-heading">
                    <i class="bi bi-tags me-2"></i>Brands
                </div>
                <div class="bc-shop-sidebar-note">
                    Brand browsing will be connected when the product catalog and brand data are ready.
                </div>
            </section>

            <section class="bc-shop-promo">
                <i class="bi bi-bag-check"></i>
                <h5>Explore BestCart</h5>
                <p>Discover products from different sellers, all in one marketplace.</p>
                <a href="bcbuyershop.php" class="btn btn-sm w-100">Browse Products</a>
            </section>

        </aside>

        <!-- MAIN SHOP CONTENT -->
        <section class="bc-shop-main">

            <!-- SEARCH -->
            <form class="input-group input-group-lg bc-shop-search" method="GET" action="bcbuyershop.php">
                <?php if ($selectedCategorySlug !== ""): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategorySlug, ENT_QUOTES, "UTF-8"); ?>">
                <?php endif; ?>

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="search"
                    name="q"
                    class="form-control"
                    placeholder="Search for products..."
                    value="<?php echo htmlspecialchars($searchTerm, ENT_QUOTES, "UTF-8"); ?>"
                >

                <button class="btn" type="submit">Search</button>
            </form>

            <!-- PROMOTIONAL BANNER -->
            <section class="bc-shop-hero">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <span class="bc-section-label">BESTCART MARKETPLACE</span>
                        <h1>Find What You Need.<br>Get More for Less.</h1>
                        <p>
                            Discover great products from different sellers
                            and find everything you need in one place.
                        </p>
                        <a href="#products" class="btn">
                            Explore Products <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="col-md-3 text-center d-none d-md-block">
                        <i class="bi bi-cart-check-fill bc-shop-hero-icon"></i>
                    </div>
                </div>
            </section>

            <!-- FEATURED CATEGORIES -->
            <section class="mb-5">
                <div class="bc-shop-section-heading">
                    <h2>Featured Categories</h2>
                    <a href="bcviewcatg.php">View All <i class="bi bi-arrow-right"></i></a>
                </div>

                <div class="row g-3">
                    <?php foreach ($categories as $category): ?>
                        <div class="col-6 col-md-4 col-xl-2">
                            <a
                                href="bcbuyershop.php?category=<?php echo urlencode($category["slug"]); ?>#products"
                                class="bc-shop-category-card"
                            >
                                <div class="bc-shop-category-icon bg-success-subtle text-success">
                                    <i class="bi <?php echo htmlspecialchars($category["icon"], ENT_QUOTES, "UTF-8"); ?>"></i>
                                </div>
                                <h3><?php echo htmlspecialchars($category["name"], ENT_QUOTES, "UTF-8"); ?></h3>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- PRODUCTS -->
            <section class="mb-4" id="products">
                <div class="bc-shop-section-heading">
                    <div>
                        <h2>
                            <?php echo $selectedCategorySlug !== ""
                                ? htmlspecialchars($selectedCategory, ENT_QUOTES, "UTF-8")
                                : "Popular Products"; ?>
                        </h2>
                        <?php if ($searchTerm !== ""): ?>
                            <p class="text-secondary small mt-1 mb-0">
                                Search results for “<?php echo htmlspecialchars($searchTerm, ENT_QUOTES, "UTF-8"); ?>”
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="bcbuyershop.php">Clear Filters <i class="bi bi-arrow-counterclockwise"></i></a>
                </div>

                <?php if (count($visibleProducts) > 0): ?>
                    <div class="row g-3">
                        <?php foreach ($visibleProducts as $product): ?>
                            <div class="col-6 col-md-4 col-xl-3">
                                <article class="bc-shop-product-card">

                                    <div class="bc-shop-product-image">
                                        <?php echo $product["icon"]; ?>

                                        <?php if (!empty($product["badge"])): ?>
                                            <span class="badge <?php echo $product["badge"] === "SALE" ? "bg-danger" : "bg-success"; ?>">
                                                <?php echo htmlspecialchars($product["badge"], ENT_QUOTES, "UTF-8"); ?>
                                            </span>
                                        <?php endif; ?>

                                        <button type="button" class="bc-shop-wishlist" aria-label="Add to wishlist">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>

                                    <div class="bc-shop-product-info">
                                        <div class="bc-shop-product-category">
                                            <?php echo htmlspecialchars($product["category"], ENT_QUOTES, "UTF-8"); ?>
                                        </div>

                                        <h3 class="bc-shop-product-name">
                                            <?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?>
                                        </h3>

                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="bc-shop-product-price">
                                                $<?php echo htmlspecialchars($product["price"], ENT_QUOTES, "UTF-8"); ?>
                                            </span>

                                            <?php if (!empty($product["old_price"])): ?>
                                                <span class="bc-shop-old-price">
                                                    $<?php echo htmlspecialchars($product["old_price"], ENT_QUOTES, "UTF-8"); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <button type="button" class="bc-shop-add-cart">
                                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                        </button>
                                    </div>

                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bc-shop-no-products">
                        <i class="bi bi-search fs-1 d-block mb-3"></i>
                        <h5 class="fw-bold">No products found</h5>
                        <p class="mb-3">Try another search term or choose a different category.</p>
                        <a href="bcbuyershop.php" class="btn bc-primary-button">Show All Products</a>
                    </div>
                <?php endif; ?>
            </section>

        </section>
    </div>
</main>

<?php include __DIR__ . "/bcfooter.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
