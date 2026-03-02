<?php
require 'db.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
  $current = $_POST['current_password'];
  $new = $_POST['new_password'];
  $confirm = $_POST['confirm_password'];

  $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
  $stmt->execute([':id' => $userId]);
  $hash = $stmt->fetchColumn();

  if (!password_verify($current, $hash)) {
    $error = "Incorrect current password.";
  } elseif ($new !== $confirm) {
    $error = "New passwords do not match.";
  } else {
    $newHash = password_hash($new, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE users SET password = :pwd WHERE id = :id");
    $stmt->execute([':pwd' => $newHash, ':id' => $userId]);
    $message = "Password changed successfully.";
  }
}

$stmt = $pdo->prepare("SELECT name FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Change Password</title>
  <link rel="stylesheet" href="style.css" />

 <style>
    /* Sidebar + container */
.container {
  display: flex;
  max-width: 1000px;
  margin: 50px auto;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.sidebar {
  width: 250px;
  background: #fff; /* baby pink */
  padding: 30px 20px;
  text-align: center;
  border-right: 1px solid #ddd;
}

.avatar {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 50%;
  margin-bottom: 15px;
  border: 3px solid #fff;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

.sidebar h3 {
  margin-bottom: 30px;
  color: #333;
  font-size: 20px;
}

nav .nav-btn {
  display: block;
  width: 100%;
  padding: 10px;
  margin-bottom: 10px;
  background: none;
  border: 1px solid #ccc;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  background-color: #fff;
  transition: 0.3s;
}

nav .nav-btn.active,
nav .nav-btn:hover {
  background-color: #000;
  color: #fff;
}

.logout {
  margin-top: 30px;
  background-color: #fff;
  border: 1px solid #000;
  padding: 10px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Main content */
.main-content {
  flex: 1;
  padding: 40px;
}

h2 {
  margin-bottom: 30px;
  font-size: 24px;
  color: #333;
}

form label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #444;
}

form input {
  width: 100%;
  padding: 10px;
  margin-bottom: 20px;
  border: 2px solid #ddd;
  border-radius: 6px;
  transition: border 0.3s;
}

form input:focus {
  border-color: #aaa;
}

.buttons {
  display: flex;
  gap: 10px;
}

button.save {
  background: #000;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
}

button.cancel {
  background: #f2f2f2;
  color: #333;
  padding: 10px 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
}

/* Messages */
.success {
  color: green;
  margin-bottom: 20px;
}

.error {
  color: red;
  margin-bottom: 20px;
}

  </style>
</head>
<body>

<div class="container">
  <aside class="sidebar">
    <img src="avatar.png" alt="User Avatar" class="avatar" />
    <h3><?= htmlspecialchars($user['name']) ?></h3>

    <nav>
      <button class="nav-btn" onclick="location.href='profile.php'">General</button>
      <button class="nav-btn" onclick="location.href='orders.php'">My Orders</button>
      <button class="nav-btn active" onclick="location.href='change_password.php'">Change Password</button>
    </nav>

    <form method="post" action="logout.php">
      <button type="submit" class="logout">🔒 Logout</button>
    </form>
  </aside>

  <main class="main-content">
    <h2>Change Password</h2>

    <?php
      if (isset($error)) echo "<p class='error'>$error</p>";
      if (isset($message)) echo "<p class='success'>$message</p>";
    ?>

    <form method="post">
      <input type="hidden" name="action" value="change_password" />

      <label>Current Password</label>
      <input type="password" name="current_password" required />

      <label>New Password</label>
      <input type="password" name="new_password" required />

      <label>Confirm Password</label>
      <input type="password" name="confirm_password" required />

      <div class="buttons">
        <button type="submit" class="save">Save changes</button>
        <button type="reset" class="cancel">Cancel</button>
      </div>
    </form>
  </main>
</div>

</body>
</html>
