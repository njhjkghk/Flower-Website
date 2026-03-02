<?php






// DB Connection
$conn = new mysqli("localhost", "root", "", "flowerfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default values
$product_count = $order_count = $user_count = 0;
$revenue = 0.00;

// Total Products
$product_result = $conn->query("SELECT COUNT(*) AS total_products FROM products");
if ($product_result && $row = $product_result->fetch_assoc()) {
    $product_count = (int)$row['total_products'];
}

// Total Orders
$order_result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
if ($order_result && $row = $order_result->fetch_assoc()) {
    $order_count = (int)$row['total_orders'];
}

// Registered Customers
$user_result = $conn->query("SELECT COUNT(*) AS total_customers FROM users");
if ($user_result && $row = $user_result->fetch_assoc()) {
    $user_count = (int)$row['total_customers'];
}

// Total Revenue
$revenue_result = $conn->query("SELECT SUM(total_price) AS revenue FROM orders");
if ($revenue_result && $row = $revenue_result->fetch_assoc()) {
    $revenue = $row['revenue'] ? (float)$row['revenue'] : 0.00;
}

// Close connection
$conn->close();
?>
<div class="sidebar">
    <h2>🌼 Admin Panel</h2>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="products.php">🌸 Manage Products</a>
    <a href="manage_orders.php">🛒 Orders</a>
    <a href="customers.php">👥 customers</a>

    <a href="manage_admin.php">🧑‍💼 Manage_admin</a>
    <a href="sales_report.php">🧾 Report</a>

    <a href="logout.php">🚪 Logout</a>
</div>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    background: url(../images/background.png) no-repeat;
    background-size: cover;
    background-position: center;            margin: 0;
            padding: 0;
        }

        .main-content {
            margin-left: 220px; /* Adjust if sidebar width differs */
            padding: 30px;
        }

        .topbar {
            font-size: 22px;
            background: #502c43ff;
            color: white;
            padding: 20px 30px;
            margin-bottom: 35px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .card {
            background: #502c43ff;
            color: white;
            padding: 25px 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .card h3 {
            margin-bottom: 12px;
            font-size: 20px;
            color: #ecf0f1;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            margin: 0;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="topbar">Welcome, Admin 👋</div>

    <div class="cards-grid">
        <div class="card">
            <h3>Total Products</h3>
            <p><?= htmlspecialchars($product_count) ?></p>
        </div>
        <div class="card">
            <h3>Total Orders</h3>
            <p><?= htmlspecialchars($order_count) ?></p>
        </div>
        <div class="card">
            <h3>Registered Customers</h3>
            <p><?= htmlspecialchars($user_count) ?></p>
        </div>
        <div class="card">
            <h3>Total Revenue</h3>
            <p>$<?= number_format($revenue, 2) ?></p>
        </div>
    </div>
</div>

</body>
</html>