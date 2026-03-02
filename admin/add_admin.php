<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (full_name, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $username, $password);
    if ($stmt->execute()) {
        $message = "Admin added successfully!";


    }  

    else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Admin</title>
    <style>
        body { background-color: #ecf0f1; font-family: Arial; padding: 30px; }
        .form-box {
            max-width: 500px; margin: auto;
            background: white; padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { display: block; margin-top: 15px; color: #2c3e50; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 10px;
            margin-top: 5px; border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #2c3e50; color: white;
            border: none; padding: 10px 20px;
            margin-top: 20px; border-radius: 5px;
            cursor: pointer;
        }
        .message {
            margin-top: 10px; color: green;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Add Admin</h2>
        <?php if ($message) echo "<p class='message'>$message</p>"; ?>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
            
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Add Admin</button>
                <a class="back-link" href="manage_admin.php">← Back to Manage Admins</a>

        </form>
    </div>
</body>
</html>