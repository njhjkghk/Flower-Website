<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];

    // Handle image upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $target_dir = "uploads";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true); 
    }
    $target_file = $target_dir . "/" . basename($image_name);

    if (move_uploaded_file($image_tmp, $target_file)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, discount, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $name, $price, $discount, $image_name);
        if ($stmt->execute()) {
            $message = "Product added successfully!";
        } else {
            $message = "Failed to add product.";
        }
        header("Location: products.php");
        exit();
    } else {
        $message = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .admin-container {
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .form-box {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-box label {
            text-align: left;
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .form-box input[type="text"],
        .form-box input[type="number"],
        .form-box input[type="file"] {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: #f9f9f9;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        .form-box input:focus {
            border-color: #2980b9;
            box-shadow: 0 0 6px rgba(41, 128, 185, 0.4);
            outline: none;
        }

        .form-box button {
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2980b9;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .form-box button:hover {
            background: #1c5986;
            transform: translateY(-2px);
        }

        .message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
    <title>Add Product</title>
</head>
<body>

<div class="admin-container">
    <h1>Add New Product</h1>
    
    <?php if ($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="form-box">
        <label>Product Name:</label>
        <input type="text" name="name" required>

        <label>Price ($):</label>
        <input type="number" step="0.01" name="price" required>

        <label>Discount (%):</label>
        <input type="number" name="discount" required>

        

        <label>Image:</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" class="btn">Add Product</button>
    </form>
</div>

</body>
</html>