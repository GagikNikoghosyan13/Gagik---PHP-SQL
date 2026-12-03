
<?php
session_start();

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: bclogin.php");
    exit;
}

// Only buyers can access this dashboard.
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

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Buyer Dashboard | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/usersitedesign.css">

    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">

</head>

<body class="bc-dashboard-page">

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg bc-main-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand bc-brand" href="#home">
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
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#buy">Buy</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#profile">Profile</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#cart">Cart</a>
                </li>

            </ul>

            <div class="bc-navbar-account">
                <span>Hello, <?php echo $username; ?></span>
                <a href="bclogout.php" class="bc-logout-link">Log Out</a>
            </div>

        </div>
    </div>
</nav>


<main class="container py-4">

    <!-- HOME SECTION -->
    <section id="home" class="bc-home-section">

        <div class="bc-welcome-panel">

            <span class="bc-section-label">BESTCART BUYER</span>

            <h1>Welcome back, <?php echo $username; ?>!</h1>

            <p>
                Welcome to your BestCart account.
                Browse products, manage your shopping activity
                and keep everything organized in one place.
            </p>

            <div class="bc-home-buttons">
                <a href="#buy" class="btn bc-primary-button">
                    Start Buying
                </a>

                <a href="#dashboard" class="btn bc-secondary-button">
                    My Dashboard
                </a>
            </div>

        </div>

    </section>


    <!-- DASHBOARD SECTION -->
    <section id="dashboard" class="bc-content-section">

        <div class="bc-section-heading">
            <div>
                <span class="bc-section-label">YOUR ACCOUNT</span>
                <h2>Dashboard</h2>
                <p>Manage your shopping activity.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="bc-dashboard-card">
                    <div class="bc-card-icon">📦</div>
                    <h5>My Orders</h5>
                    <p>View and track your purchases.</p>
                    <span class="bc-coming-soon">Coming soon</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="bc-dashboard-card">
                    <div class="bc-card-icon">♡</div>
                    <h5>Wishlist</h5>
                    <p>Keep track of products you like.</p>
                    <span class="bc-coming-soon">Coming soon</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="bc-dashboard-card">
                    <div class="bc-card-icon">🕒</div>
                    <h5>Recently Viewed</h5>
                    <p>Return to products you viewed earlier.</p>
                    <span class="bc-coming-soon">Coming soon</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="bc-dashboard-card">
                    <div class="bc-card-icon">✉</div>
                    <h5>Messages</h5>
                    <p>Communicate with sellers.</p>
                    <span class="bc-coming-soon">Coming soon</span>
                </div>
            </div>

        </div>

    </section>


    <!-- BUY SECTION -->
    <section id="buy" class="bc-content-section">

        <div class="bc-section-heading">
            <div>
                <span class="bc-section-label">SHOPPING</span>
                <h2>Buy</h2>
                <p>Discover products available on BestCart.</p>
            </div>
        </div>

        <div class="bc-placeholder-panel">

            <div class="bc-card-icon">🛍️</div>

            <h4>Explore BestCart</h4>

            <p>
                The product catalog will appear here once
                we connect the product database.
            </p>

        </div>

    </section>


    <!-- PROFILE SECTION -->
    <section id="profile" class="bc-content-section">

        <div class="bc-section-heading">
            <div>
                <span class="bc-section-label">PERSONAL INFORMATION</span>
                <h2>My Profile</h2>
                <p>View your account information.</p>
            </div>
        </div>

        <div class="bc-profile-card">

            <div class="bc-profile-avatar">
                <?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?>
            </div>

            <div class="bc-profile-information">

                <h4><?php echo $username; ?></h4>

                <p>Buyer Account</p>

                <div class="bc-profile-detail">
                    <span>Username</span>
                    <strong><?php echo $username; ?></strong>
                </div>

                <div class="bc-profile-detail">
                    <span>Account Type</span>
                    <strong>Buyer</strong>
                </div>

            </div>

        </div>

    </section>


    <!-- CART SECTION -->
    <section id="cart" class="bc-content-section">

        <div class="bc-section-heading">
            <div>
                <span class="bc-section-label">YOUR SHOPPING</span>
                <h2>Shopping Cart</h2>
                <p>Review the products you want to purchase.</p>
            </div>
        </div>

        <div class="bc-placeholder-panel">

            <div class="bc-card-icon">🛒</div>

            <h4>Your cart is currently empty</h4>

            <p>
                Products you add to your shopping cart
                will appear here.
            </p>

            <a href="#buy" class="btn bc-primary-button">
                Browse Products
            </a>

        </div>

    </section>

</main>


<?php include __DIR__ . "/bcfooter.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
