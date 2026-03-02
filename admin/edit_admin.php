<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");

// Hubi in ID la helay
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_admins.php");
    exit;
}

$id = intval($_GET['id']);
$message = "";

// Soo hel xogta admin-ka
$stmt = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    die("Admin not found.");
}

// Marka la submit gareeyo formka
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE admins SET full_name = ?, username = ?, password = ? WHERE id = ?");
        $update->bind_param("sssi", $full_name, $username, $password, $id);
    } else {
        $update = $conn->prepare("UPDATE admins SET full_name = ?, username = ? WHERE id = ?");
        $update->bind_param("ssi", $full_name, $username, $id);
    }

    if ($update->execute()) {
        // Redirect to manage_admins.php after successful update
        header("Location: manage_admin.php");
        exit;
    } else {
        $message = "Failed to update admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ecf0f1;
            margin: 0;
            padding: 40px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(44, 62, 80, 0.2);
        }

        h2 {
            color: #2c3e50;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #2c3e50;
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            background-color: #2c3e50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1a252f;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #2c3e50;
        }

        .message {
            background: #dff0d8;
            color: #3c763d;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-left: 5px solid #3c763d;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Admin</h2>

    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>" required>

        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>

        <label>Password (optional):</label>
        <input type="password" name="password">

        <button type="submit">Update Admin</button>
    </form>

    <a href="manage_admins.php" class="back-link">← Back to Manage Admins</a>
</div>

</body>
</html>