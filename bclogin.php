
<?php
session_start();

require_once __DIR__ . "/../Functions/serverdatabase.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get the login information.
    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($identifier === "" || $password === "") {

        $error = "Please enter your login details.";

    } else {

        try {

            // Find the account using its username or email.
            $sql = "SELECT * FROM users
                    WHERE username = :username
                    OR email = :email
                    LIMIT 1";

            $stmt = $serverdb->prepare($sql);

            $stmt->execute([
                ":username" => $identifier,
                ":email" => $identifier
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check whether the account exists and the password is correct.
            if ($user && password_verify($password, $user["password"])) {

                // Create a fresh session ID after successful login.
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];

                // Decide where to send the user.
                if ($user["role"] === "seller") {

                    // Check whether this seller has completed registration.
                    $profileCheck = $serverdb->prepare(
                        "SELECT id FROM seller_profiles
                         WHERE user_id = :user_id
                         LIMIT 1"
                    );

                    $profileCheck->execute([
                        ":user_id" => $user["id"]
                    ]);

                    $sellerProfile = $profileCheck->fetch(PDO::FETCH_ASSOC);

                    if ($sellerProfile) {

                        $_SESSION["debug_test"] = "SELLER_SESSION_WORKS";

                        header("Location: bcsellerhome.php");
                        exit;

                    } else {

                        header("Location: bcsellerregistration.php");
                        exit;

                    }

                } elseif ($user["role"] === "admin") {

                    header("Location: bcadminhome.php");
                    exit;

                } else {

                    header("Location: bcbuyerhome.php");
                    exit;

                }

            } else {

                $error = "Incorrect username, email, or password.";

            }

        } catch (PDOException $e) {

            $error = "Something went wrong. Please try again.";

        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/usersitedesign.css">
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
            data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-dark rounded-pill px-3" href="bclogin.php">
                        <i class="bi bi-person"></i> Sign In
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-dark rounded-pill px-3" href="bccreateacc.php">
                        <i class="bi bi-person"></i> Join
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
<div class="account-container">
<br><br><br>
    <div class="account-card">

        <h1>BestCart</h1>
        <p class="subtitle">Welcome back!</p>

        <?php if (isset($_GET["registered"])): ?>
            <div class="alert alert-success">
                Account created successfully! You can now log in.
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username or Email</label>

                <input
                    type="text"
                    name="identifier"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Log In
            </button>

        </form>

        <p class="account-link">
            Don't have an account?
            <a href="bccreateacc.php">Create one</a>
        </p>

    </div>

</div>
<br><br><br><br><br><br>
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
</body>
</html>
