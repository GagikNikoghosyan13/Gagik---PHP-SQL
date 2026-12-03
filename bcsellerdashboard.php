<?php
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    die("ERROR: Missing user_id or role.");
}

if ($_SESSION["role"] !== "seller") {
    die("ERROR: Your role is not seller. Current role: " . $_SESSION["role"]);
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
    <title>Seller Dashboard | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Design/sellersitedesign.css">
    <link rel="icon" type="image/png" href="/Gallery/bcbuyerfavicon.png">
</head>

<body>
<nav class="navbar navbar-expand-lg seller-navbar sticky-top">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand seller-brand" href="bcsellerhome.php">
            <span class="brand-mark">BC</span>
            <span class="brand-text">
                <strong>BestCart</strong>
                <small>SELLER CENTER</small>
            </span>
        </a>

        <!-- Mobile toggle -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sellerNavbar"
            aria-controls="sellerNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation -->
        <div class="collapse navbar-collapse" id="sellerNavbar">

            <ul class="navbar-nav ms-lg-4 me-auto">

                <li class="nav-item">
                    <a class="nav-link active"
                       aria-current="page"
                       href="bcsellerdashboard.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcsellproducts.php">
                        My Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcaddproduct.php">
                        Add Product
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bcsellerorders.php">
                        Orders
                    </a>
                </li>

                <!-- Account dropdown -->
                <div class="dropdown">

                    

<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="account-username">
                            <?= $username ?>
                        </span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="bcsellerhome.php">Seller Home</a></li>
            <li><a class="dropdown-item" href="bcsellerprofile.php">Store Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="bclogout.php">Log Out</a></li>
          </ul>
        </li>

                    </ul>

            </ul>

            <!-- Right-side actions -->
            <div class="seller-nav-actions">

                <a href="index.php" class="store-link">
                    Visit Store
                </a>


                </div>

            </div>

        </div>
    </div>
</nav>
<main class="container-fluid px-md-4">

    <!-- Dashboard heading -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap
                align-items-center pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Dashboard</h1>

        <div class="btn-toolbar mb-2 mb-md-0">

            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">
                    Share
                </button>

                <button type="button" class="btn btn-sm btn-outline-secondary">
                    Export
                </button>
            </div>

            <div class="dropdown">
                <button
                    class="btn btn-sm btn-outline-secondary dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    This week
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Today</a></li>
                    <li><a class="dropdown-item" href="#">This week</a></li>
                    <li><a class="dropdown-item" href="#">This month</a></li>
                    <li><a class="dropdown-item" href="#">This year</a></li>
                </ul>
            </div>

        </div>
    </div>


    <!-- Analytics Chart -->
    <div class="chart-container my-4">
    <canvas id="myChart" aria-label="Sales analytics chart"></canvas>
</div>


    <!-- Analytics Table -->
    <h2>Sales Analytics</h2>

    <div class="table-responsive small">

        <table class="table table-striped table-sm">

            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Product</th>
                    <th scope="col">Category</th>
                    <th scope="col">Units Sold</th>
                    <th scope="col">Gross Sales</th>
                    <th scope="col">Net Earnings</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td colspan="6" class="text-center py-4">
                        No sales analytics available yet.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</main>
<!-- Chart.js library MUST load before chart initialization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.2.1/dist/chart.umd.min.js"></script>

<!-- Chart initialization -->
<script>
const ctx = document.getElementById("myChart");

new Chart(ctx, {
    type: "line",

    data: {
        labels: [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday",
            "Sunday"
        ],

        datasets: [{
            label: "Sales",
            data: [153, 213, 184, 240, 234, 280, 260],

            lineTension: 0,
            backgroundColor: "rgba(23, 107, 69, 0.1)",
            borderColor: "#176b45",
            borderWidth: 3,
            pointBackgroundColor: "#176b45",
            pointRadius: 4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.2.1/dist/chart.umd.min.js"></script>
</body>
</html>