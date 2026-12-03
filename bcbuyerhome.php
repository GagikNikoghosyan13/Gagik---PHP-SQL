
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

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Home | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/bchome.css">

    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">

</head>

<body class="bc-home-page">

<nav class="navbar navbar-expand-lg bc-home-navbar">
    <div class="container">

        <a class="navbar-brand" href="bcbuyerhome.php">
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


<main class="bc-home-container">

    <section class="bc-home-hero">

        <span class="bc-home-eyebrow">BESTCART BUYER SPACE</span>

        <h1>Welcome to BestCart, <?= $username ?>!</h1>

        <p>
            Your shopping starts here. Explore products, manage your
            account, check your orders, and keep your favorite items
            organized in one place.
        </p>

    </section>


    <section class="bc-home-heading">

        <h2>Your Navigation Panel</h2>

        <p>Choose where you would like to go.</p>

    </section>


    <div class="row g-4">

        <div class="col-sm-6 col-lg-3">
            <a href="index.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▦</div>
                    <h3>Dashboard</h3>
                    <p>View your account overview, orders, and shopping activity.</p>
                    <div class="bc-home-card-action">
                        Open Dashboard <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="buy.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▣</div>
                    <h3>Buy</h3>
                    <p>Explore the BestCart catalog and discover products.</p>
                    <div class="bc-home-card-action">
                        Start Shopping <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="profile.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">♙</div>
                    <h3>Profile</h3>
                    <p>View and manage your personal account information.</p>
                    <div class="bc-home-card-action">
                        Open Profile <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="cart.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">🛒</div>
                    <h3>Cart</h3>
                    <p>Review the products you plan to purchase.</p>
                    <div class="bc-home-card-action">
                        Open Cart <span>→</span>
                    </div>
                </article>
            </a>
        </div>

    </div>


    <div class="bc-home-bottom">
        BestCart &copy; <?= date("Y") ?>. All rights reserved.
    </div>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
