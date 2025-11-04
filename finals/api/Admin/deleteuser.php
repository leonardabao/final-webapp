<?php
session_start();
require_once '../../dbconn.php';

// Only allow admin to delete
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header("Location: ../../Login/login.php");
//     exit();
// }

if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    try {
        // Delete user only if inactive
        $stmt = $conn->prepare("DELETE FROM users WHERE userId = :id AND status = 'inactive'");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();

        $_SESSION['message'] = "User deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
    }
}

header("Location: index.php");
exit();
?>
