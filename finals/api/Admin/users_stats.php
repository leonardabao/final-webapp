<?php
require_once "../dbconn.php";

try {
  $buyers = $pdo->query("SELECT COUNT(*) FROM buyer WHERE role='buyer'")->fetchColumn();
  $sellers = $pdo->query("SELECT COUNT(*) FROM seller WHERE role='seller'")->fetchColumn();

  echo json_encode([
    'buyers' => $buyers,
    'sellers' => $sellers
  ]);
} catch (Exception $e) {
  echo json_encode(['error' => $e->getMessage()]);
}
?>
