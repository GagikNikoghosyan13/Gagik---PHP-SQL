
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: bclogin.php");
    exit;
}

$username = $_SESSION["username"];
$role = $_SESSION["role"];

$roleNames = [
    "user" => "Buyer",
    "seller" => "Seller",
    "admin" => "Administrator"
];

$displayRole = $roleNames[$role] ?? "Unknown";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Design/usersitedesign.css">
    <link rel="icon" type="image/png" href="/Gallery/bcfavicon.png">
</head>

<body>

<div class="account-container">

    <div class="account-card">

        <h1>BestCart</h1>

        <p class="subtitle">Your Dashboard</p>

        <div class="alert alert-success text-center">
            Successfully logged in!
        </div>

        <h4 class="text-center mb-4">
            Welcome, <?= htmlspecialchars($username) ?>!
        </h4>

        <div class="border rounded-3 p-3 mb-3">

            <p class="mb-2">
                <strong>User ID:</strong>
                <?= htmlspecialchars((string)$userId = $_SESSION["user_id"]) ?>
            </p>

            <p class="mb-0">
                <strong>Account Type:</strong>
                <?= htmlspecialchars($displayRole) ?>
            </p>

        </div>

        <a href="bclogin.php" class="btn btn-primary w-100">
            Back to Login
        </a>

    </div>

</div>

</body>
</html>
