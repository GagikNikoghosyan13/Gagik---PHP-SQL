
<?php
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: bclogin.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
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

    <title>Administrator Home | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/bchome.css">

    <link rel="icon" type="image/png" href="/Gallery/bcfavicon.png">

    <link rel="icon" type="image/png" href="/Gallery/bcfavicon.png">

</head>

<body class="bc-home-page bc-admin-home">

<nav class="navbar navbar-expand-lg bc-home-navbar">
    <div class="container">

        <a class="navbar-brand" href="bcadminhome.php">
            BestCart
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#adminHomeNavbar"
            aria-controls="adminHomeNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminHomeNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="bcadminhome.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadmindashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadminusers.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadminproducts.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadmincategories.php">Categories</a>
                </li>
            </ul>

            <div class="bc-home-user">
                <span class="bc-home-username">
                    <?= $username ?>
                </span>

                <span class="bc-home-role">ADMIN</span>

                <a class="bc-home-logout" href="bclogout.php">
                    Log Out
                </a>
            </div>

        </div>
    </div>
</nav>


<main class="bc-home-container">

    <section class="bc-home-hero">

        <span class="bc-home-eyebrow">BESTCART ADMINISTRATION</span>

        <h1>Welcome, <?= $username ?>!</h1>

        <p>
            Welcome to the BestCart administration center.
            Manage platform users, sellers, products, categories,
            and orders from one place.
        </p>

    </section>


    <section class="bc-home-heading">

        <h2>Administration Panel</h2>

        <p>Choose the area you want to manage.</p>

    </section>


    <div class="row g-4">

        <div class="col-sm-6 col-lg-4">
            <a href="bcadmindashboard.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▦</div>
                    <h3>Dashboard</h3>
                    <p>View the overall BestCart platform overview.</p>
                    <div class="bc-home-card-action">
                        Open Dashboard <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadminusers.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">♙</div>
                    <h3>Users</h3>
                    <p>View and manage registered buyer accounts.</p>
                    <div class="bc-home-card-action">
                        Manage Users <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadminsellers.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">♧</div>
                    <h3>Sellers</h3>
                    <p>Review and manage seller accounts.</p>
                    <div class="bc-home-card-action">
                        Manage Sellers <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadminproducts.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▣</div>
                    <h3>Products</h3>
                    <p>Review and manage products listed on BestCart.</p>
                    <div class="bc-home-card-action">
                        Manage Products <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadmincategories.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▤</div>
                    <h3>Categories</h3>
                    <p>Organize the product categories on the platform.</p>
                    <div class="bc-home-card-action">
                        Manage Categories <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadminorders.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">▧</div>
                    <h3>Orders</h3>
                    <p>Review and monitor customer orders.</p>
                    <div class="bc-home-card-action">
                        Manage Orders <span>→</span>
                    </div>
                </article>
            </a>
        </div>

        <div class="col-sm-6 col-lg-4">
            <a href="bcadminprofile.php" class="bc-home-card-link">
                <article class="bc-home-card">
                    <div class="bc-home-card-icon">♙</div>
                    <h3>My Profile</h3>
                    <p>View your administrator account information.</p>
                    <div class="bc-home-card-action">
                        Open Profile <span>→</span>
                    </div>
                </article>
            </a>
        </div>

    </div>


    <div class="bc-home-bottom">
        BestCart Administration &copy; <?= date("Y") ?>.
    </div>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
