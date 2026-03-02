<?php
$conn = new mysqli("localhost", "root", "", "flowerfusion");
$id = intval($_GET['id']);
$conn->query("DELETE FROM admins WHERE id = $id");
header("Location: manage_admins.php");
exit;
?>