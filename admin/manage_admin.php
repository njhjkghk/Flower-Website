<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM admins");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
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

        .btn-add {
            display: inline-block;
            background-color: #2c3e50;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background-color: #1a252f;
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
            background-color: #f4f6f6;
        }

        .action-links a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 4px;
            color: white;
            margin: 0 3px;
            font-weight: bold;
        }

        .edit-btn {
            background-color: #2980b9;
        }

        .edit-btn:hover {
            background-color: #21618c;
        }

        .delete-btn {
            background-color: #e74c3c;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <h2>Manage Admins</h2>
    <a href="add_admin.php" class="btn-add">+ Add New Admin</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td class="action-links">
                <a href="edit_admin.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                <a href="delete_admin.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this admin?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>