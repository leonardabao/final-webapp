<?php
session_start();
require_once "../../dbconn.php";

if (!isset($_SESSION['seller_id'])) {
    $_SESSION['seller_id'] = 4; // Demo Seller
}
$seller_id = $_SESSION['seller_id'];

header("Content-Type: application/json");

// Get all messages for this seller
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE seller_id=? ORDER BY id DESC");
    $stmt->execute([$seller_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Reply or send message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $pdo->prepare("UPDATE messages SET reply=? WHERE id=? AND seller_id=?");
    $stmt->execute([$data['reply'], $data['id'], $seller_id]);
    echo json_encode(["status" => "replied"]);
    exit;
}
?>
