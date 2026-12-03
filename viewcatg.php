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

    <link rel="icon" type="image/png" href="/Gallery/favicon.png">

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
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-dark rounded-pill px-3" href="#">
                        <i class="bi bi-person"></i> Sign In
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
            placeholder="Search for categories...">

        <button class="btn btn-warning px-4" type="button">
            Search
        </button>

    </div>


    <!-- HERO BANNER -->

    <section class="hero p-4 p-md-5 mb-5">

        <div class="row align-items-center">

            <div class="col-md-8">

                <span class="badge bg-warning text-dark mb-3">
                    BESTCART MARKETPLACE
                </span>

                <h1 class="display-5">
                    Over 1000 Categories
                    <br>
                    Find Anything
                </h1>

                <p class="text-white-50 mt-3">
                    Discover great products from different sellers
                    and find everything you need in one place.
                </p>

                <a href="#categories" class="btn btn-warning btn-lg mt-2">
                    Explore Categories
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-4 text-center mt-4 mt-md-0">

                <i class="bi bi-cart-check-fill"
                    style="font-size: 130px; color: #ffad42;"></i>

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

                <a href="viewcatg.php" class="btn btn-outline-secondary rounded-pill">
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

                        <a href="viewcatg.php?type=<?= (int)$type['id'] ?>"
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
