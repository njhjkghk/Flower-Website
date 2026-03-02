<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Your Order</title>
    <style>
        body {
            background: #f0f0f0;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .order-form {
            background: white;
            padding: 30px;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #e91e63;
        }
        label {
            margin-top: 10px;
            display: block;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #e91e63;
            color: white;
            border: none;
            margin-top: 20px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #c2185b;
        }
    </style>
</head>
<body>

<div class="order-form">
    <h2>Place Your Order</h2>
    <form action="submit_order.php" method="POST">
        <label>Full Name:</label>
        <input type="text" name="customer_name" required>

        <label>Phone:</label>
        <input type="text" name="phone" required>

        <label>Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <input type="submit" value="Submit Order">
    </form>
</div>

</body>
</html>