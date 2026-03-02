<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "flowerfusion";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Flower Inventory Query
$flower_stats = $conn->query("
    SELECT 
        flower_name, 
        total_quantity, 
        sold_quantity, 
        bad_quantity,
        (total_quantity - sold_quantity - bad_quantity) AS remaining_quantity
    FROM flowers_inventory
");

// Total Orders & Revenue
$total_orders = $conn->query("SELECT COUNT(*) AS total_orders FROM orders")->fetch_assoc()['total_orders'];
$total_revenue = $conn->query("SELECT SUM(total_price) AS total_revenue FROM orders")->fetch_assoc()['total_revenue'];

// Top Selling Products
$top_products = $conn->query("
    SELECT product_name, SUM(quantity) AS sold 
    FROM orders 
    GROUP BY product_name 
    ORDER BY sold DESC 
    LIMIT 5
");

// Monthly Chart Data
$chart_data = $conn->query("
    SELECT DATE_FORMAT(order_date, '%M') AS month, SUM(total_price) AS monthly_total 
    FROM orders 
    GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
    ORDER BY order_date
");

$months = [];
$totals = [];

while($row = $chart_data->fetch_assoc()) {
    $months[] = $row['month'];
    $totals[] = $row['monthly_total'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            margin: 0;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #2c3e50;
        }
        .stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        .stat-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            width: 200px;
        }
        .stat-box h2 {
            color: #ff6f91;
            margin: 0;
        }
        .inventory-table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .inventory-table th {
            background-color:  #2c3e50;
            color: white;
            padding: 12px 15px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .inventory-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .inventory-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .inventory-table tr:hover {
            background-color: #f1f1f1;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table th, table td {
            padding: 10px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table th {
            background: #2c3e50;
            color: white;
        }
        .chart-container {
            width: 80%;
            margin: 30px auto;
        }
    </style>
</head>
<body>

    <h1>Sales Dashboard</h1>

    <!-- STATISTICS -->
    <div class="stats">
        <div class="stat-box">
            <h3>Total Orders</h3>
            <h2><?php echo $total_orders; ?></h2>
        </div>
        <div class="stat-box">
            <h3>Total Revenue</h3>
            <h2>$<?php echo number_format($total_revenue, 2); ?></h2>
        </div>
    </div>

   

    <!-- CHART -->
    <div class="chart-container">
        <canvas id="salesChart"></canvas>
    </div>
 <!-- INVENTORY TABLE (SARE LOO QAADAY) -->
    <h2>Flower Inventory Status</h2>
    <table class="inventory-table">
        <tr>
            <th>Flower Name</th>
            <th>Total Quantity</th>
        </tr>
        <?php while($row = $top_products->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['sold']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <!-- TOP PRODUCTS -->
`    <table>
       
        <?php while($row = $top_products->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['sold']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- CHART.JS SCRIPT -->
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Monthly Revenue',
                    data: <?php echo json_encode($totals); ?>,
                    backgroundColor: '#ff6f91'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
