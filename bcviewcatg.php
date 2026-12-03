<?php
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: bclogin.php");
    exit;
}

if ($_SESSION["role"] !== "user") {
    header("Location: bclogin.php");
    exit;
}

$username = htmlspecialchars(
    $_SESSION["username"],
    ENT_QUOTES,
    "UTF-8"
);
?>
<?php

require_once __DIR__ . '/../Functions/categoriesdatabase.php';


// Get the selected main category from the URL.
$selectedTypeId = filter_input(
    INPUT_GET,
    'type',
    FILTER_VALIDATE_INT
);


// Validate the selected ID.
$validTypeIds = array_map(
    'intval',
    array_column($categoryTypes, 'id')
);

if (
    $selectedTypeId === false ||
    (
        $selectedTypeId !== null &&
        !in_array($selectedTypeId, $validTypeIds, true)
    )
) {
    $selectedTypeId = null;
}


// Find the selected main category.
$selectedCategoryType = null;

foreach ($categoryTypes as $type) {

    if ((int)$type['id'] === $selectedTypeId) {
        $selectedCategoryType = $type;
        break;
    }

}


// Load individual categories only after a main category is selected.
$subcategories = [];

if ($selectedTypeId !== null) {

    $categoryQuery = $viewallcatgDb->prepare("
        SELECT *
        FROM categories
        WHERE catg_type = :type
        ORDER BY name ASC
    ");

    $categoryQuery->execute([
        ':type' => $selectedTypeId
    ]);

    $subcategories = $categoryQuery->fetchAll();

}


// Count the entries displayed on the current screen.
$categoryCount = $selectedTypeId === null
    ? count($categoryTypes)
    : count($subcategories);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BestCart - Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">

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

<body>


<nav class="navbar navbar-expand-lg bc-home-navbar">
    <div class="container">

        <a class="navbar-brand bc-brand" href="bcbuyerhome.php">
            BestCart
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#buyerHomeNavbar"
            aria-controls="buyerHomeNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="buyerHomeNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="bcbuyerhome.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcbuyershop.php">Buy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cart.php">Cart</a>
                </li>
            </ul>

            <div class="bc-home-user">
                <span class="bc-home-username">
                    <?= $username ?>
                </span>

                <span class="bc-home-role">BUYER</span>

                <a class="bc-home-logout" href="bclogout.php">
                    Log Out
                </a>
            </div>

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
            placeholder="Search for categories...">

        <button class="btn btn-success px-4" type="button">
            Search
        </button>

    </div>


    <!-- PROMOTIONAL BANNER -->
            <section class="bc-shop-hero">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <span class="bc-section-label">BESTCART MARKETPLACE</span>
                        <h1>Over 1000 Categories<br>Find Anything</h1>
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


    <!-- CATEGORY LIST -->

    <section class="mb-5" id="categories">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

            <div>

                <h3 class="section-title mb-1">

                    <?php if ($selectedCategoryType !== null): ?>
                        <?= htmlspecialchars($selectedCategoryType['name'], ENT_QUOTES, 'UTF-8') ?>
                    <?php else: ?>
                        All Categories
                    <?php endif; ?>

                </h3>

                <small class="text-secondary">
                    <?= number_format($categoryCount) ?> Categories
                </small>

            </div>

            <?php if ($selectedCategoryType !== null): ?>

                <a href="bcviewcatg.php" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left"></i>
                    Back to Categories
                </a>

            <?php endif; ?>

        </div>


        <?php if ($selectedCategoryType !== null): ?>

            <!-- AVAILABLE THEMES FOR THIS MAIN CATEGORY -->

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <label for="categoryTheme" class="form-label fw-semibold">
                        <i class="bi bi-palette me-1"></i> Choose a Theme
                    </label>

                    <select class="form-select" id="categoryTheme">

                        <option value="">Select a theme...</option>

                        <?php foreach ($themes as $theme): ?>

                            <option
                                value="<?= htmlspecialchars($theme['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                data-description="<?= htmlspecialchars($theme['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                <?= ($selectedCategoryType['theme'] ?? '') === $theme['slug'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($theme['name'], ENT_QUOTES, 'UTF-8') ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="text-secondary d-block mt-2" id="themeDescription">
                        Choose one of the available themes for this main category.
                    </small>

                    <small class="text-secondary d-block mt-1">
                        Theme selection is displayed here for now; saving and applying it will be the next step.
                    </small>

                </div>

            </div>

        <?php endif; ?>


        <div class="row g-3">

            <?php if ($selectedCategoryType === null): ?>

                <!-- FIRST LEVEL: MAIN CATEGORIES FROM viewcatg.sql -->

                <?php foreach ($categoryTypes as $type): ?>

                    <div class="col-6 col-md-4 col-lg-3">

                        <a href="bcviewcatg.php?type=<?= (int)$type['id'] ?>"
                           class="text-decoration-none text-dark">

                            <div class="card category-card border-0 shadow-sm h-100">

                                <div class="card-body text-center py-4">

                                    <div class="category-icon mb-3">

                                        <i class="bi <?= htmlspecialchars($type['icon'] ?: 'bi-grid', ENT_QUOTES, 'UTF-8') ?>"></i>

                                    </div>

                                    <h6 class="mb-2">
                                        <?= htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h6>

                                    <small class="text-secondary">
                                        <?= htmlspecialchars($type['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </small>

                                </div>

                            </div>

                        </a>

                    </div>

                <?php endforeach; ?>


            <?php else: ?>

                <!-- SECOND LEVEL: MATCHING CATEGORIES FROM viewallcatg.sql -->

                <?php if (!empty($subcategories)): ?>

                    <?php foreach ($subcategories as $subcategory): ?>

                        <div class="col-6 col-md-4 col-lg-3">

                            <a href="products.php?category=<?= urlencode($subcategory['slug']) ?>"
                               class="text-decoration-none text-dark">

                                <div class="card category-card border-0 shadow-sm h-100">

                                    <div class="card-body text-center py-4">

                                        <div class="category-icon mb-3">

                                            <i class="bi <?= htmlspecialchars($subcategory['icon'] ?: 'bi-tag', ENT_QUOTES, 'UTF-8') ?>"></i>

                                        </div>

                                        <h6 class="mb-2">
                                            <?= htmlspecialchars($subcategory['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </h6>

                                        <small class="text-secondary">
                                            <?= htmlspecialchars($subcategory['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </small>

                                    </div>

                                </div>

                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12 text-center py-5">

                        <h5>No categories found.</h5>

                        <p class="text-secondary">
                            There are currently no subcategories in this category.
                        </p>

                    </div>

                <?php endif; ?>

            <?php endif; ?>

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

<script>
    const categoryTheme = document.getElementById("categoryTheme");
    const themeDescription = document.getElementById("themeDescription");

    if (categoryTheme && themeDescription) {
        const updateThemeDescription = () => {
            const selectedOption = categoryTheme.options[categoryTheme.selectedIndex];
            themeDescription.textContent = selectedOption.dataset.description ||
                "Choose one of the available themes for this main category.";
        };

        categoryTheme.addEventListener("change", updateThemeDescription);
        updateThemeDescription();
    }
</script>

</body>
</html>
