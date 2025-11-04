<?php
session_start();
require_once "dbconn.php";
$sellerId = $_SESSION['seller_id'] ?? 1; // test value

$total = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId")->fetchColumn();
$available = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId AND status='Available'")->fetchColumn();
$sold = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId AND status='Sold'")->fetchColumn();

echo json_encode(['total'=>$total, 'available'=>$available, 'sold'=>$sold]);
?>
