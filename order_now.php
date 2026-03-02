<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Now</title>
    <style>
        body { background-color: #fff0f5; font-family: Arial; }
        .container {
            width: 90%; max-width: 800px; margin: 30px auto; background: #fff;
            border-radius: 10px; padding: 25px; box-shadow: 0 0 10px #f8c1da;
        }
        h2 { text-align: center; color: #ff69b4; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td {
            padding: 10px; text-align: center; border-bottom: 1px solid #eee;
        }
        th { background-color: #ffe6f0; color: #ff69b4; }
        input, textarea, select {
            width: 100%; padding: 10px; margin-top: 8px;
            border: 1px solid #ffb6c1; border-radius: 6px;
        }
        .btn {
            background: #ff69b4; color: white; padding: 12px;
            border: none; border-radius: 6px; width: 100%;
            margin-top: 15px; cursor: pointer; font-weight: bold;
        }
        .btn:hover { background: #ff4da6; }
    </style>
</head>
<body>

<div class="container">
    <h2>Place Your Order</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
    <table>
        <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>
        <?php $total = 0;
        foreach ($_SESSION['cart'] as $item):
            $sub = $item['price'] * $item['quantity'];
            $total += $sub; ?>
            <tr>
                <td><?= $item['product'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td>$<?= number_format($sub, 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p style="text-align:right; color:#ff69b4; margin-top:10px;">
        <strong>Total:</strong> $<?= number_format($total, 2) ?>
    </p>
<form action="submit_order.php" method="POST">
    <input type="hidden" name="total_price" value="<?= $total ?>">

    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
        <input type="hidden" name="product_name[]" value="<?= htmlspecialchars($item['product']) ?>">
        <input type="hidden" name="quantity[]" value="<?= (int)$item['quantity'] ?>">
        <input type="hidden" name="price[]" value="<?= number_format($item['price'], 2, '.', '') ?>">
    <?php endforeach; ?>

    <label>Full Name:</label>
    <input type="text" name="customer_name" required>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <label>Address:</label>
    <textarea name="address" required></textarea>

<label>Payment Method:</label>
<select name="payment" id="payment" required onchange="toggleTxnIdField()">
    <option value="">--Select Payment Method--</option>
    <option value="cash">💵 Cash on Delivery</option>
    <option value="mobile">📱 Mobile Payment</option>
</select>

<div id="txn_id_div" style="display:none; margin-top:10px;">
    <label>Mobile Payment Transaction ID:</label>
    <input type="text" name="mobile_txn_id" placeholder="Enter Transaction ID">
</div>

<script>
function toggleTxnIdField() {
    let payment = document.getElementById('payment').value;
    let txnDiv = document.getElementById('txn_id_div');
    let txnInput = txnDiv.querySelector('input');

    if (payment === 'mobile') {
        txnDiv.style.display = 'block';
        txnInput.required = true;
    } else {
        txnDiv.style.display = 'none';
        txnInput.required = false;
        txnInput.value = ""; // haddii user ku noqdo cash, input-ka waa la nadiifiyaa
    }
}
</script>

    <button type="submit" class="btn">Confirm & Place Order</button>
</form>
    <?php else: ?>
        <p style="color:#ff69b4;">Your cart is empty.</p>
    <?php endif; ?>
</div>

</body>
</html>