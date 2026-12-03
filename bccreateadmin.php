<!doctype html>
<html>
<head>
    <link rel="icon" type="image/png" href="/Gallery/bcfavicon.png">
</head>
<body>
<?php
session_start();

require_once __DIR__ . '/../Functions/serverdatabase.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = "GagikUltraAdmin";
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } else {

        try {

            // Make sure the username and email are not already used.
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

                $error = "This username or email is already registered.";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users
                        (username, email, password, role)
                        VALUES
                        (:username, :email, :password, :role)";

                $stmt = $serverdb->prepare($sql);

                $stmt->execute([
                    ":username" => $username,
                    ":email" => $email,
                    ":password" => $hashedPassword,
                    ":role" => "admin"
                ]);

                // Automatically log in the new administrator.
                $_SESSION["user_id"] = (int) $serverdb->lastInsertId();
                $_SESSION["username"] = $username;
                $_SESSION["role"] = "admin";

                header("Location: bcadminhome.php");
                exit;
            }

        } catch (PDOException $e) {

            $error = "Could not create the administrator account.";
        }
    }
}
?>


</body>
</html>
