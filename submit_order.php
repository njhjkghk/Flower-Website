<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "flowerfusion";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$customer_name = $_POST['customer_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$payment = $_POST['payment'] ?? '';

$product_names = $_POST['product_name'] ?? [];
$quantities = $_POST['quantity'] ?? [];
$prices = $_POST['price'] ?? [];
$total_price = $_POST['total_price'] ?? 0;

if (empty($customer_name) || empty($phone) || empty($address) || empty($payment)) {
    die("Please fill in all required fields.");
}

for ($i = 0; $i < count($product_names); $i++) {
    $p_name = $conn->real_escape_string($product_names[$i]);
    $qty = (int)$quantities[$i];
    $price = (float)$prices[$i];

    $sql = "INSERT INTO orders (product_name, quantity, total_price, customer_name, phone, address) 
            VALUES ('$p_name', $qty, $price, '$customer_name', '$phone', '$address')";

    $conn->query($sql);
}
$payment = $_POST['payment'] ?? '';

if($payment === 'mobile') {
    $txn_id = trim($_POST['mobile_txn_id'] ?? '');
    if(empty($txn_id)) {
        die('Please provide your Mobile Payment Transaction ID.');
    }
    // Halkan waxaad ku dari kartaa verification manual ama otomaatig ah
} elseif($payment === 'cash') {
    // Ma jiro txn id, codsiga waa OK, lacagta waa la bixin doonaa delivery-ga
} else {
    die('Invalid payment method selected.');
}
// Clear cart
// Clear cart
unset($_SESSION['cart']);

// Redirect to success page
header("Location: order-success.php");
exit();

$conn->close();
?>