<?php
session_start();

// Данни за връзка с MySQL
$host = "localhost";
$dbname = "ptdp";
$username = "root";
$password = "1234"; // при XAMPP по подразбиране е празно

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   

} catch (PDOException $e) {
    die("Грешка: " . $e->getMessage());
}
?>