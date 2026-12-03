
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

require_once __DIR__ . "/../Functions/serverdatabase.php";

$stmt = $serverdb->prepare(
    "SELECT id, username, email, role
     FROM users
     WHERE id = :id AND role = 'seller'
     LIMIT 1"
);

$stmt->execute([
    ":id" => $_SESSION["user_id"]
]);

$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile) {
    $_SESSION = [];
    session_destroy();

    header("Location: bclogin.php");
    exit;
}

$username = htmlspecialchars($profile["username"], ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($profile["email"], ENT_QUOTES, "UTF-8");
$userId = (int) $profile["id"];
$initial = htmlspecialchars(strtoupper(substr($profile["username"], 0, 1)));
$_SESSION["username"] = $profile["username"];
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Seller Profile | BestCart</title>

    <link rel="icon" type="image/png" href="../Gallery/bestcart-favicon-64x64.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">
</head>

<body class="bc-profile-page bc-profile-seller">

<nav class="navbar navbar-expand-lg bc-profile-navbar">
    <div class="container">

        <a class="navbar-brand" href="bcsellerhome.php">BestCart</a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sellerProfileNavbar"
            aria-controls="sellerProfileNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="sellerProfileNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="bcsellerhome.php">Home</a>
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
                <li class="nav-item">
                    <a class="nav-link active" href="bcsellerprofile.php">Profile</a>
                </li>
            </ul>

            <div class="bc-profile-user">
                <span class="bc-profile-username"><?= $username ?></span>
                <span class="bc-profile-role">SELLER</span>
                <a href="bclogout.php" class="bc-profile-logout">Log Out</a>
            </div>

        </div>
    </div>
</nav>


<main class="bc-profile-container">

    <div class="bc-profile-heading">
        <h1>Seller Profile</h1>
        <p>View your BestCart seller account information.</p>
    </div>

    <div class="bc-profile-layout">

        <section class="bc-profile-summary">

            <div class="bc-profile-avatar">
                <?= $initial ?>
            </div>

            <h3><?= $username ?></h3>

            <p><?= $email ?></p>

            <span class="bc-profile-type">SELLER ACCOUNT</span>

        </section>


        <section class="bc-profile-details">

            <h2>Seller Account Information</h2>

            <p>Your registered seller account details.</p>

            <div class="bc-profile-field">
                <span>Username</span>
                <strong><?= $username ?></strong>
            </div>

            <div class="bc-profile-field">
                <span>Email Address</span>
                <strong><?= $email ?></strong>
            </div>

            <div class="bc-profile-field">
                <span>Account ID</span>
                <strong>#<?= $userId ?></strong>
            </div>

            <div class="bc-profile-field">
                <span>Account Type</span>
                <strong>Seller</strong>
            </div>

            <div class="bc-profile-shortcuts">
                <a href="bcsellerdashboard.php" class="bc-profile-shortcut">
                    Seller Dashboard →
                </a>

                <a href="bcsellproducts.php" class="bc-profile-shortcut">
                    My Products →
                </a>

                <a href="bcsellerorders.php" class="bc-profile-shortcut">
                    My Orders →
                </a>
            </div>

        </section>

    </div>

</main>


<footer class="bc-profile-footer">
    BestCart Seller Center &copy; <?= date("Y") ?>.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
