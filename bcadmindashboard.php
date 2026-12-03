<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: bclogin.php");
    exit;
}

$username = htmlspecialchars($_SESSION["username"]);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Design/adminsitedesign.css">
    <link rel="icon" type="image/png" href="/Gallery/bcfavicon.png">
</head>

<body>
<?php include __DIR__ . "/bcnavbar.php"; ?>
<nav class="navbar dashboard-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">BestCart</a>

        <div>
            <span class="me-3">Administrator: <?= $username ?></span>
            <a href="bclogout.php">Logout</a>
        </div>
    </div>
</nav>

<main class="dashboard-container">

    <h2 class="dashboard-title mb-2">Administration Panel</h2>
    <p>Welcome, <?= $username ?>! Manage and monitor BestCart from here.</p>

    <div class="row g-4 mt-3">

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Users</h5>
                <p>View and manage registered buyer accounts.</p>
                <a href="#" class="dashboard-button">Manage Users</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Sellers</h5>
                <p>Review and manage seller accounts.</p>
                <a href="#" class="dashboard-button">Manage Sellers</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Products</h5>
                <p>Review and manage marketplace listings.</p>
                <a href="#" class="dashboard-button">Manage Products</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Categories</h5>
                <p>Create, edit and organize product categories.</p>
                <a href="#" class="dashboard-button">Manage Categories</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Orders</h5>
                <p>Monitor marketplace orders.</p>
                <a href="#" class="dashboard-button">Manage Orders</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Reports</h5>
                <p>Review reports and reported listings.</p>
                <a href="#" class="dashboard-button">View Reports</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <h5>Statistics</h5>
                <p>Monitor marketplace activity and statistics.</p>
                <a href="#" class="dashboard-button">View Statistics</a>
            </div>
        </div>

    </div>
</main>

</body>
</html>