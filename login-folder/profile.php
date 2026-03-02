
<?php
session_start(); // ← MUHIIM!
?>

<?php
require 'db.php';

$userId = $_SESSION['user_id'];

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_info') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $company = $_POST['company'];

  $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email, company = :company WHERE id = :id");
  $stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':company' => $company,
    ':id' => $userId
  ]);

  $message = "Personal information updated successfully.";
}

// Fetch current info
$stmt = $pdo->prepare("SELECT name, email, company FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Profile</title>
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
    <img src="./images/frame.avif" alt="User Avatar" class="avatar" />
<h3>Safa</h3>
    <nav>
      <button class="nav-btn active" onclick="location.href='profile.php'">General</button>
      <button class="nav-btn" onclick="location.href='orders.php'">My Orders</button>
      <button class="nav-btn" onclick="location.href='change_password.php'">Change Password</button>
    </nav>

    <form method="post" action="logout.php">
      <button type="submit" class="logout">🔒 Logout</button>
    </form>
  </aside>

  <main class="main-content">
    <h2>Personal Information</h2>
    <?php if (isset($message)) echo "<p class='success'>$message</p>"; ?>
    <form method="post">
      <input type="hidden" name="action" value="update_info" />
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required />

      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />

      <label>Company</label>
      <input type="text" name="company" value="<?= htmlspecialchars($user['company']) ?>" />

      <div class="buttons">
        <button type="submit" class="save">Save changes</button>
        <button type="reset" class="cancel">Cancel</button>
      </div>
    </form>
  </main>
</div>

</body>
</html>
