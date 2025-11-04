<?php
session_start();
require_once "../../dbconn.php";

if(!isset($_SESSION['seller_id'])) exit;

$message_id = $_POST['message_id'];
$reply = $_POST['reply'];

// Get original message
$stmt = $pdo->prepare("SELECT sender_id FROM messages WHERE id=?");
$stmt->execute([$message_id]);
$sender = $stmt->fetchColumn();

// Insert reply as a new message
if($sender){
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$_SESSION['seller_id'], $sender, $reply]);
    header("Location: sellerdashboard.php");
}
?>
