<?php
require_once("../../dbconn.php");
session_start();

$buyerId = 3; // Sample
$carId = $_POST['carId'];
$sellerId = $_POST['sellerId'];
$message = $_POST['message'];

$stmt = $pdo->prepare("INSERT INTO messages (car_id, seller_id, buyer_id, message) VALUES (?, ?, ?, ?)");
$stmt->execute([$carId, $sellerId, $buyerId, $message]);

echo "<script>alert('Message sent to Seller!'); window.location='buyer_dashboard.php';</script>";
?>
