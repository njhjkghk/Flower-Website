<?php
session_start();
require '../db.php';

// Hubi in admin uu login yahay
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Hubi in ID la helay
if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    
    // Tirtir order-ka
    $sql = "DELETE FROM orders WHERE id = $order_id";
    if ($conn->query($sql)) {
        header("Location: orders.php?deleted=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Order ID lama helin.";
}
?>