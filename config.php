<?php
$host = "localhost";
$db_name = "jwt_activity";
$username = "root"; // Change if you have a different MySQL username
$password = "";     // Change if you have a MySQL password

$secret_key = "YOUR_SUPER_SECRET_KEY_MUST_BE_AT_LEAST_32_CHARS"; // Change this to a random string

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    echo "Connection error: " . $exception->getMessage();
}
?>