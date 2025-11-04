<?php


$host = 'localhost';
$dbname = 'carzone_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $connection = new PDO($dsn, $username, $password);
    echo "Successfully Connecteds:";
} catch (Exception $e) {
    echo "Failed to Connect:";
    $e->getMessage();
}
?>
