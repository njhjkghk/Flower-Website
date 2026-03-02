




<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$product = isset($_GET['product']) ? $_GET['product'] : '';
$price = isset($_GET['price']) ? floatval($_GET['price']) : 0;
$image = isset($_GET['image']) ? $_GET['image'] : '';

if ($product && $price > 0) {
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product'] === $product) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    unset($item);

    if (!$found) {
        $_SESSION['cart'][] = [
            'product' => $product,
            'price' => $price,
            'quantity' => 1,
            'image' => $image
        ];
    }
}

// ✅ Redirect with success GET param
header('Location: cart.php?success=1&product=' . urlencode($product));
exit;
?>