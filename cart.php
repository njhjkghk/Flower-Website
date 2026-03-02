<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Haddii Update Cart la riixay
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $index => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
            $_SESSION['cart'][$index]['quantity'] = $qty;
        } else {
            unset($_SESSION['cart'][$index]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Your Shopping Cart</title>
<style>
    body {
        background-color: #fff0f5;
        font-family: Arial, sans-serif;
        margin: 0; padding: 0;
    }

    .cart-container {
        width: 85%;
        max-width: 900px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 0 10px #f8c1da;
    }

    h2 {
        text-align: center;
        color: #ff69b4;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: center;
        vertical-align: middle;
    }

    th {
        background-color: #ffe6f0;
        color: #ff69b4;
        font-weight: 600;
    }

    img {
        width: 60px;
        height: 60px;
        border-radius: 5px;
        object-fit: cover;
    }

    input[type="checkbox"] {
        transform: scale(1.3);
        cursor: pointer;
    }

    input[type="number"] {
        width: 60px;
        padding: 5px;
        border-radius: 6px;
        border: 1px solid #ff69b4;
        text-align: center;
        font-weight: 600;
        color: #ff69b4;
    }

    input[type="number"]:focus {
        outline: none;
        border-color: #ff4da6;
        box-shadow: 0 0 5px #ff4da6;
    }

    .remove-link {
        color: #ff69b4;
        font-weight: bold;
        font-size: 20px;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .remove-link:hover {
        color: #ff4da6;
    }

    .selected-total {
        margin-top: 20px;
        font-size: 18px;
        color: #ff69b4;
        font-weight: 600;
        text-align: right;
    }

    .place-order-btn, .update-cart-btn {
        display: inline-block;
        margin: 20px 10px 0 10px;
        padding: 12px 30px;
        background-color: #ff69b4;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .place-order-btn:hover, .update-cart-btn:hover {
        background-color: #ff4da6;
    }

    .buttons-container {
        text-align: center;
        
    }


.btn.back {
     text-align: center;
    background-color: #f8c8dc;
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
    font-family: Arial, sans-serif;
    font-weight: bold;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: inline-block;
}

.btn.back:hover {
    background-color: #f4a6c1;
    transform: translateY(-2px);
}


</style>
</head>
<body>

<div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p style="text-align:center; color:#ff69b4;">Your cart is empty.</p>
            <a href="index.php" class="btn back">← Back to shop</a>
    <?php else: ?>
    <form method="POST" action="cart.php">
    <table>
        <thead>
            <tr>
                <th>Select</th>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $index => $item): 
                $rowTotal = $item['price'] * $item['quantity'];
            ?>
            <tr>
                <td><input type="checkbox" class="select-item" data-index="<?php echo $index ?>" data-price="<?php echo $item['price'] ?>" data-quantity="<?php echo $item['quantity'] ?>" /></td>
                <td><img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product']); ?>"></td>
                <td><?php echo htmlspecialchars($item['product']); ?></td>
                <td>$<span class="price"><?php echo number_format($item['price'], 2); ?></span></td>
                <td><input type="number" class="quantity-input" data-index="<?php echo $index ?>" name="quantity[<?php echo $index; ?>]" value="<?php echo $item['quantity']; ?>" min="1" /></td>
                <td>$<span class="row-total" id="row-total-<?php echo $index ?>"><?php echo number_format($rowTotal, 2); ?></span></td>
                <td><a href="remove_from_cart.php?index=<?php echo $index; ?>" class="remove-link" title="Remove">&times;</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="selected-total">
        Selected Total: $<span id="selected-total">0.00</span>
    </div>

    <div class="buttons-container">
        <button type="button" class="place-order-btn" onclick="placeOrder()">Order Now</button>
    </div>
    </form>

    <?php endif; ?>
</div>

<script>
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const checkboxes = document.querySelectorAll('.select-item');
    const selectedTotalSpan = document.getElementById('selected-total');

    // Update the row total based on quantity change
    quantityInputs.forEach(input => {
        input.addEventListener('input', e => {
            let index = e.target.dataset.index;
            let price = parseFloat(e.target.closest('tr').querySelector('.price').textContent);
            let qty = parseInt(e.target.value) || 1;
            if (qty < 1) {
                qty = 1;
                e.target.value = 1;
            }
            let rowTotal = price * qty;
            document.getElementById('row-total-' + index).textContent = rowTotal.toFixed(2);

            // Update the data-quantity attribute for the checkbox (if exists)
            const checkbox = document.querySelector('.select-item[data-index="'+index+'"]');
            if (checkbox) {
                checkbox.dataset.quantity = qty;
                checkbox.dataset.total = rowTotal;
            }

            updateSelectedTotal();
        });
    });

    // Update the selected total sum when checkboxes are toggled
    checkboxes.forEach(chk => {
        chk.addEventListener('change', updateSelectedTotal);
    });

    function updateSelectedTotal() {
        let total = 0;
        checkboxes.forEach(chk => {
            if (chk.checked) {
                let index = chk.dataset.index;
                let qty = parseInt(document.querySelector('.quantity-input[data-index="'+index+'"]').value);
                let price = parseFloat(document.querySelector('.quantity-input[data-index="'+index+'"]').closest('tr').querySelector('.price').textContent);
                total += price * qty;
            }
        });
        selectedTotalSpan.textContent = total.toFixed(2);
    }

    // Initialize selected total on page load
    updateSelectedTotal();

    function placeOrder() {
        window.location.href = "order_now.php";
    }
</script>

</body>
</html>