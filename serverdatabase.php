<?php

$host = "localhost";
$port = "3306";
$dbname = "bestcart_accounts";
$username = "bestcart_user";
$password = 'YOUR_PRIVATE_PASSWORD';

try {
    $serverdb = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $serverdb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $serverdb->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>