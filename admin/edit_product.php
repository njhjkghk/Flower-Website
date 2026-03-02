<?php
// Ku xir database-ka
$conn = new mysqli("localhost", "root", "", "flowerfusion");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hel ID-ga product-ka la edit-gareynayo
if (!isset($_GET['id'])) {
    die("Product ID not found");
}
$id = intval($_GET['id']);

// Haddii la update gareynayo (form la submit gareeyay)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Check if image was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = "uploads/" . basename($image);

        // Move image
        if (!move_uploaded_file($image_tmp, $image_path)) {
            die("Failed to upload image.");
        }

        // Update with image
        $sql = "UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdssi", $name, $price, $description, $image, $id);
    } else {
        // Update without image
        $sql = "UPDATE products SET name=?, price=?, description=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsi", $name, $price, $description, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Product updated successfully'); window.location.href='manage_products.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Soo qaado product-kii database-ka si loo muujiyo
$sql = "SELECT * FROM products WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="admin-style.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
}

.form-container {
    max-width: 500px;
    margin: 50px auto;
    background: #fff;
    padding: 25px 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
}

input[type="text"],
input[type="number"],
input[type="file"],
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    resize: vertical;
}

.btn {
    background-color: #28a745;
    color: #fff;
    border: none;
    padding: 12px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    border-radius: 5px;
}

.btn:hover {
    background-color: #218838;
}
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Product</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label>Price:</label>
            <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

            <label>Description:</label>
            <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

            <label>Current Image:</label><br>
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="150"><br><br>

            <label>Change Image:</label>
            <input type="file" name="image">

            <input type="submit" value="Update Product" class="btn">
        </form>
    </div>
</body>
</html>