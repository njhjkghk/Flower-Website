<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <style>
        body {
            background-color: #ecf0f1;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .add-btn:hover {
            background-color: #212085ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        img {
            width: 70px;
            height: auto;
            border-radius: 6px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .btn {
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .edit-btn {
            background-color: #2980b9;
        }

        .edit-btn:hover {
            background-color: #1f618d;
        }

        .delete-btn {
            background-color: #e74c3c;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        .delete-btn::before {
            content: "✖ ";
        }

        .edit-btn::before {
            content: "✔ ";
        }
    </style>
</head>
<body>

<h2>Manage Products</h2>

<a href="add_product.php" class="add-btn">+ Add New Product</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Product name</th>
            <th>Price ($)</th>
            <th>Discount (%)</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= number_format($row['price'], 2) ?></td>
            <td><?= $row['discount'] ?>%</td>
            <td>
                <a href="edit_product.php?id=<?= $row['id'] ?>">
                    <button class="btn edit-btn"></button>
                </a>
                <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">
                    <button class="btn delete-btn"></button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>