<?php
// get_ratings.php
header('Content-Type: application/json');
require 'db_connection.php'; // your PDO connection file

$ratingStmt = $conn->query("SELECT ratings, COUNT(*) as total FROM messages WHERE ratings IS NOT NULL GROUP BY ratings");
$ratingsData = $ratingStmt->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$counts = [];

foreach ($ratingsData as $row) {
    $labels[] = ucfirst($row['ratings']);
    $counts[] = $row['total'];
}

echo json_encode(['labels' => $labels, 'counts' => $counts]);
