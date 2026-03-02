
<?php
session_start();
include 'db.php'; // DB Connection

$message = "";

// Register
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO customers (name, email, password) VALUES ('$name', '$email', '$password')");
        $message = "Registration successful! You can now login.";
    }
}

// Login
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['name'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link rel="stylesheet" href="auth.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #ffe4ec;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.auth-container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    width: 350px;
    text-align: center;
}

h2 {
    color: #ff3c7c;
    margin-bottom: 20px;
}

.tabs button {
    background: #ff3c7c;
    color: white;
    border: none;
    padding: 8px 15px;
    margin: 5px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.tabs button:hover {
    background: #ff5c9c;
}

.form {
    display: none;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
}

.form.active {
    display: flex;
}

.form input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

.form button {
    background: #ff3c7c;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.form button:hover {
    background: #ff5c9c;
}

.msg {
    color: #e60026;
    margin: 10px 0;
}
    </style>
</head>
<body>
<div class="auth-container">
    <h2>Customer Account</h2>
    <?php if ($message) echo "<p class='msg'>$message</p>"; ?>

    <div class="tabs">
        <button onclick="showForm('login')">Login</button>
        <button onclick="showForm('register')">Register</button>
    </div>

    <form id="login" method="POST" class="form active">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <form id="register" method="POST" class="form">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
</div>

<script>
function showForm(form) {
    document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));
    document.getElementById(form).classList.add('active');
}
</script>
</body>
</html>







