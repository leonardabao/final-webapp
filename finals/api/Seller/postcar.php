<?php
session_start();
require_once "../../dbconn.php";

if(!isset($_SESSION['seller_id'])) exit;

$seller_id = $_SESSION['seller_id'];
$make = $_POST['make'];
$model = $_POST['model'];
$price = $_POST['price'];

// Upload image
if(isset($_FILES['image'])){
    $imgName = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], '../../uploads/'.$imgName);
    $imagePath = 'uploads/'.$imgName;
    $stmt = $pdo->prepare("INSERT INTO cars (seller_id, make, model, price, image, status, created_at) VALUES (?,?,?,?,?,'Available',NOW())");
    $stmt->execute([$seller_id,$make,$model,$price,$imagePath]);
    header("Location: sellerdashboard.php");
}
?>
