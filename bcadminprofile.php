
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

require_once __DIR__ . "/../Functions/serverdatabase.php";

$stmt = $serverdb->prepare(
    "SELECT id, username, email, role
     FROM users
     WHERE id = :id AND role = 'admin'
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

    <title>Administrator Profile | BestCart</title>

    <link rel="icon" type="image/png" href="../Gallery/bestcart-favicon-64x64.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/bcprofile.css">
</head>

<body class="bc-profile-page bc-profile-admin">

<nav class="navbar navbar-expand-lg bc-profile-navbar">
    <div class="container">

        <a class="navbar-brand" href="bcadminhome.php">BestCart</a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#adminProfileNavbar"
            aria-controls="adminProfileNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminProfileNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="bcadminhome.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadmindashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadminusers.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadminsellers.php">Sellers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadminproducts.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bcadmincategories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="bcadminprofile.php">Profile</a>
                </li>
            </ul>

            <div class="bc-profile-user">
                <span class="bc-profile-username"><?= $username ?></span>
                <span class="bc-profile-role">ADMIN</span>
                <a href="bclogout.php" class="bc-profile-logout">Log Out</a>
            </div>

        </div>
    </div>
</nav>


<main class="bc-profile-container">

    <div class="bc-profile-heading">
        <h1>Administrator Profile</h1>
        <p>View your BestCart administrator account information.</p>
    </div>

    <div class="bc-profile-layout">

        <section class="bc-profile-summary">

            <div class="bc-profile-avatar">
                <?= $initial ?>
            </div>

            <h3><?= $username ?></h3>

            <p><?= $email ?></p>

            <span class="bc-profile-type">ADMINISTRATOR</span>

        </section>


        <section class="bc-profile-details">

            <h2>Administrator Account Information</h2>

            <p>Your registered administrator account details.</p>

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
                <strong>Administrator</strong>
            </div>

            <div class="bc-profile-shortcuts">
                <a href="bcadmindashboard.php" class="bc-profile-shortcut">
                    Admin Dashboard →
                </a>

                <a href="bcadminusers.php" class="bc-profile-shortcut">
                    Manage Users →
                </a>

                <a href="bcadminsellers.php" class="bc-profile-shortcut">
                    Manage Sellers →
                </a>
            </div>

        </section>

    </div>

</main>


<footer class="bc-profile-footer">
    BestCart Administration &copy; <?= date("Y") ?>.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
