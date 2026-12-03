
<?php
session_start();

require_once __DIR__ . "/../Functions/serverdatabase.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Collect the information from the form.
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "user";

    // 2. Validate the submitted information.
    if ($username === "" || $email === "" || $password === "") {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif (!in_array($role, ["user", "seller"], true)) {

        $error = "Invalid account role.";

    } else {

        try {

            // 3. Check whether the username or email is already used.
            $check = $serverdb->prepare(
                "SELECT id FROM users
                 WHERE username = :username OR email = :email
                 LIMIT 1"
            );

            $check->execute([
                ":username" => $username,
                ":email" => $email
            ]);

            if ($check->fetch()) {

                $error = "That username or email is already registered.";

            } else {

                // 4. Hash the password before storing it anywhere.
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // 5. If this is a seller, send them to seller registration.
                if ($role === "seller") {

                    session_regenerate_id(true);

                    $_SESSION["pending_seller_signup"] = [
                        "username" => $username,
                        "email" => $email,
                        "password" => $hashedPassword
                    ];

                    header("Location: bcsellerregistration.php");
                    exit;

                }

                // 6. If this is a buyer, create their account immediately.
                $insert = $serverdb->prepare(
                    "INSERT INTO users (username, email, password, role)
                     VALUES (:username, :email, :password, 'user')"
                );

                $insert->execute([
                    ":username" => $username,
                    ":email" => $email,
                    ":password" => $hashedPassword
                ]);

                // 7. Log the new buyer in automatically.
                $userId = (int) $serverdb->lastInsertId();

                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["username"] = $username;
                $_SESSION["role"] = "user";

                // 8. Send the buyer to their Home page.
                header("Location: bcbuyerhome.php");
                exit;
            }

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $error = "That username or email is already registered.";
            } else {
                $error = "Something went wrong. Please try again.";
            }

        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create Account | BestCart</title>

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

    <div class="account-card">

        <h1>BestCart</h1>
        <p class="subtitle">Create your account</p>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    maxlength="50"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    minlength="8"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Account Type</label>

                <select name="role" class="form-select" required>
                    <option value="user">Buyer</option>
                    <option value="seller">Seller</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Create Account
            </button>

        </form>

        <p class="account-link">
            Already have an account?
            <a href="bclogin.php">Log in</a>
        </p>

    </div>

</div>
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
