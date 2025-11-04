<?php
require_once("../../dbconn.php");
session_start();

$buyerId = 3; // sample logged-in buyer
$carId = $_POST['carId'] ?? null;

if ($carId) {
    $stmt = $pdo->prepare("INSERT INTO orders (carId, buyerId) VALUES (:carId, :buyerId)");
    $stmt->execute(['carId' => $carId, 'buyerId' => $buyerId]);
    echo "<script>alert('Order placed successfully!'); window.location='buyer_dashboard.php';</script>";
} else {
    echo "<script>alert('Error: Missing car info.'); window.location='buyer_dashboard.php';</script>";
}
?>
