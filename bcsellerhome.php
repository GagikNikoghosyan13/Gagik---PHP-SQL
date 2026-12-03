
<?php
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: bclogin.php");
    exit;
}

if ($_SESSION["role"] !== "seller") {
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

    <title>Seller Home | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/bchome.css">

    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">

</head>

<body class="bc-home-page bc-seller-home">

<nav class="navbar navbar-expand-lg bc-home-navbar">
    <div class="container">

        <a class="navbar-brand" href="bcsellerhome.php">
            BestCart
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sellerHomeNavbar"
            aria-controls="sellerHomeNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="sellerHomeNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="bcsellerhome.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcsellerdashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcsellproducts.php">My Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcaddproduct.php">Add Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcsellerorders.php">Orders</a>
                </li>
            </ul>

            <div class="bc-home-user">
                <span class="bc-home-username">
                    <?= $username ?>
                </span>

                <span class="bc-home-role">SELLER</span>

                <a class="bc-home-logout" href="bclogout.php">
                    Log Out
                </a>
            </div>

        </div>
    </div>
</nav>


<main class="bc-home-container">

    <section class="bc-home-hero">

        <span class="bc-home-eyebrow">BESTCART SELLER SPACE</span>

        <h1>Welcome to your store, <?= $username ?>!</h1>

        <p>
            Manage your store from one place. Organize your products,
            add new listings, follow customer orders, and manage
            your seller account.
        </p>

    </section>


    <section class="bc-home-heading">

        <h2>Seller Navigation Panel</h2>

        <p>Choose the section you want to manage.</p>

    </section>


    <div class="row g-4">

        <div class="col-sm-6 col-lg-4">
            <a href="bcsellerdashboard.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▦</div>
                    <h3>Dashboard</h3>
                    <p>View your store overview and seller activity.</p>
                    <div class="bc-home-card-action">
                        Open Dashboard <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcsellproducts.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▣</div>
                    <h3>My Products</h3>
                    <p>View and manage the products listed in your store.</p>
                    <div class="bc-home-card-action">
                        View Products <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcaddproduct.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">＋</div>
                    <h3>Add Product</h3>
                    <p>Create a new product listing for BestCart buyers.</p>
                    <div class="bc-home-card-action">
                        Add a Product <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcsellerorders.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▤</div>
                    <h3>Orders</h3>
                    <p>Review orders placed by customers.</p>
                    <div class="bc-home-card-action">
                        View Orders <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcsellerprofile.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">♙</div>
                    <h3>My Profile</h3>
                    <p>View and manage your seller account information.</p>
                    <div class="bc-home-card-action">
                        Open Profile <span>→</span>
                    </div>
                </article>
            </a>
        </div>

    </div>


    <div class="bc-home-bottom">
        BestCart Seller Center &copy; <?= date("Y") ?>.
    </div>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
