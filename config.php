<?php
$host = "localhost";
$user = "root";
$pass = "tushar@1105#";
$dbname = "project";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
