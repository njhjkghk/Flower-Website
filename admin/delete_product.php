<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Marka hore raadso sawirka si aad u tirtirto
    $select = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $select->bind_param("i", $id);
    $select->execute();
    $select->store_result();

    if ($select->num_rows > 0) {
        $select->bind_result($image);
        $select->fetch();

        // Tirtir sawirka
        if (!empty($image) && file_exists('uploaded_img/' . $image)) {
            unlink('uploaded_img/' . $image);
        }

        // Tirtir xogta database-ka
        $delete = $conn->prepare("DELETE FROM products WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
    }

    header("Location: products.php");
    exit();
} else {
    echo "Product ID lama helin!";
}
?>
<head>
    <style>
        .delete-btn {
    background-color: #ff4d4d;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}

.delete-btn:hover {
    background-color: #cc0000;
}
    </style>
</head>