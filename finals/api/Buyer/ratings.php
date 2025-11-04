<?php
require_once("../../dbconn.php");
session_start();

$buyerId = 3;
$sellerId = $_POST['sellerId'];
$carId = $_POST['carId'];
$rating = $_POST['rating'] ?? null;

if ($rating) {
    $stmt = $pdo->prepare("INSERT INTO ratings (buyerId, sellerId, carId, ratingValue) VALUES (?, ?, ?, ?)");
    $stmt->execute([$buyerId, $sellerId, $carId, $rating]);
    echo "<script>alert('Thank you for rating!'); window.location='buyer_dashboard.php';</script>";
} else {
    echo "<script>alert('Please select a rating.'); window.location='buyer_dashboard.php';</script>";
}
?>
